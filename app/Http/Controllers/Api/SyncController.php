<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SyncController extends Controller
{
    private function switchDb(Request $request)
    {
        $tenant = $request->user();
        config(['database.connections.tenant.database' => $tenant->database]);

        // Set the default connection to 'tenant' for this request
        config(['database.default' => 'tenant']);

        DB::purge('tenant');
        DB::reconnect('tenant');
    }

    public function upsync(Request $request)
    {
        $this->switchDb($request);

        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->input('data');
        $response = [];

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            DB::transaction(function () use ($data, &$response) {
                foreach ($data as $tableName => $records) {
                    $modelName = $this->getModelName($tableName);
                    if (!$modelName) {
                        continue;
                    }

                    // Cache column information to avoid repeated DB queries
                    static $tableColumnInfo = [];
                    if (!isset($tableColumnInfo[$tableName])) {
                        $columns = DB::select("SHOW COLUMNS FROM `$tableName`");
                        $requiredColumns = [];
                        foreach ($columns as $column) {
                            // Check for NOT NULL columns without a default value, excluding 'id' and 'remote_reference_id'
                            if ($column->Null === 'NO' && $column->Default === null && $column->Extra !== 'auto_increment' && $column->Field !== 'id' && $column->Field !== 'remote_reference_id') {
                                $requiredColumns[$column->Field] = $column->Type;
                            }
                        }
                        $tableColumnInfo[$tableName] = $requiredColumns;
                    }
                    $requiredColumnsForTable = $tableColumnInfo[$tableName];

                    // Before syncing, set sync to false for all existing records in the table.
                    // This helps identify records that are no longer in the source data.
                    if (Schema::hasColumn($tableName, 'sync')) {
                        DB::table($tableName)->update(['sync' => false]);
                    }

                    $response[$tableName] = [];
                    $upsertData = [];

                    foreach ($records as $record) {
                        $remoteId = $record['id'];
                        $selfId = $record['remote_reference_id'];
                        if (!empty($selfId)) {
                            $record['id'] = $selfId;
                        } else {
                            unset($record['id']);
                        }
                        $record['remote_reference_id'] = $remoteId;
                        // Mark the incoming records as synced.
                        $record['sync'] = true;

                        // Fill missing required columns with default values based on type
                        foreach ($requiredColumnsForTable as $columnName => $columnType) {
                            if (!isset($record[$columnName])) {
                                if (Str::contains($columnType, ['varchar', 'char', 'text'])) {
                                    $record[$columnName] = 'N/A';
                                } elseif (Str::contains($columnType, ['int', 'decimal', 'float', 'double'])) {
                                    $record[$columnName] = 0;
                                } elseif (Str::contains($columnType, ['date', 'timestamp'])) {
                                    $record[$columnName] = Carbon::now()->format('Y-m-d H:i:s');
                                }
                                // Add more type handling if necessary
                            }
                        }
                    // Remove any fields that don't exist in the table
                    $record = array_intersect_key($record, array_flip(Schema::getColumnListing($tableName)));

                    if (isset($record['created_at'])) {
                        $record['created_at'] = Carbon::parse($record['created_at'])->format('Y-m-d H:i:s');
                    }
                    if (isset($record['updated_at'])) {
                        $record['updated_at'] = Carbon::parse($record['updated_at'])->format('Y-m-d H:i:s');
                    }

                    $upsertData[] = $record;
                }

                if (!empty($upsertData)) {
                    // Collect all unique keys from all records to ensure all columns are considered for update.
                    $updateColumns = [];
                    foreach ($upsertData as $data) {
                        $updateColumns = array_merge($updateColumns, array_keys($data));
                    }
                    $updateColumns = array_unique($updateColumns);
                    // Remove the unique key and any other keys you don't want to be updated from the update list.
                    $updateColumns = array_diff($updateColumns, ['id']);

                    $modelName::upsert($upsertData, ['remote_reference_id'], $updateColumns);
                }

                // Fetch the mapping of remote_reference_id to id and reverse it in the response
                $response[$tableName] = $modelName::whereIn('remote_reference_id', array_column($records, 'id'))
                    ->get(['id', 'remote_reference_id'])
                    ->map(function ($item) {
                        return [
                            'id' => $item->remote_reference_id, // The original remote ID becomes the 'id' in the response
                            'remote_reference_id' => $item->id, // The new local ID becomes the 'remote_reference_id' in the response
                        ];
                    })
                    ->toArray();
            }
            });
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        return response()->json(['upsync_data' => $response]);
    }

    public function downsync(Request $request)
    {
        $this->switchDb($request);

        $downsyncData = [];
        $tables = Schema::getTableListing();

        foreach ($tables as $tableName) {
            // Check if the table has 'remote_reference_id' and 'sync' columns
            if (Schema::hasColumn($tableName, 'remote_reference_id') && Schema::hasColumn($tableName, 'sync')) {
                $records = DB::table($tableName)
                    ->whereNull('remote_reference_id')
                    ->orWhere('sync', 0)
                    ->get();

                if ($records->isNotEmpty()) {
                    $columnsToSelect = array_diff(Schema::getColumnListing($tableName), ['sync']);
                    $downsyncData[$tableName] = $records->select($columnsToSelect)->toArray();
                }
            }
        }

        return response()->json(['downsync_data' => $downsyncData]);
    }


    public function downsyncAck(Request $request)
    {
        $this->switchDb($request);

        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->input('data');
        $ackResponse = [];

        try {
            DB::transaction(function () use ($data, &$ackResponse) {
                foreach ($data as $tableName => $records) {
                    $ackResponse[$tableName] = [];
                    foreach ($records as $record) {
                        $localId = $record['remote_reference_id']; // This is the 'id' in the tenant DB
                        $remoteId = $record['id']; // This is the 'remote_reference_id' to be set in the tenant DB

                        $updateData = [
                            'remote_reference_id' => $remoteId,
                        ];

                        if (Schema::hasColumn($tableName, 'sync')) {
                            $updateData['sync'] = true;
                        }

                        $updated = DB::table($tableName)
                                    ->where('id', $localId)
                                    ->update($updateData);

                        if ($updated) {
                            $ackResponse[$tableName][] = [
                                'id' => $remoteId, // Original remote ID from client
                                'remote_reference_id' => $localId, // Local ID in tenant DB
                                'status' => 'acknowledged'
                            ];
                        } else {
                            $ackResponse[$tableName][] = [
                                'id' => $remoteId,
                                'remote_reference_id' => $localId,
                                'status' => 'failed_to_acknowledge'
                            ];
                        }
                    }
                }
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred during downsync acknowledgment.', 'error' => $e->getMessage()], 500);
        }

        return response()->json(['downsync_ack_data' => $ackResponse]);
    }

    private function getModelName(string $tableName): ?string
    {
        $modelName = 'App\\Models\\' . Str::studly(Str::singular($tableName));

        if (class_exists($modelName)) {
            return $modelName;
        }

        return null;
    }
}
