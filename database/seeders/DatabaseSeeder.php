<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test Admin',
        //     'email' => 'admin@example.com',
        //     'password' => bcrypt('password'),
        //     'email_verified_at' => now(),
        // ]);

        // Locations (must be created before assets that reference them)
        $locations = [
            ['location_name' => 'Main Warehouse', 'description' => 'Central storage for all items', 'parent_id' => null],
            ['location_name' => 'Site A', 'description' => 'Primary operation site', 'parent_id' => null],
            ['location_name' => 'Site B', 'description' => 'Secondary operation site', 'parent_id' => null],
            ['location_name' => 'Warehouse Shelf A1', 'description' => 'Spares & Consumables Section', 'parent_id' => 1],
            ['location_name' => 'Warehouse Shelf B2', 'description' => 'Tools & Equipment Section', 'parent_id' => 1],
            ['location_name' => 'Warehouse Shelf C3', 'description' => 'Extra Items & Supplies Section', 'parent_id' => 1],
            ['location_name' => 'Site A Store Room', 'description' => 'On-site equipment storage', 'parent_id' => 2],
            ['location_name' => 'Site B Equipment Lock', 'description' => 'Secondary site storage', 'parent_id' => 3],
            ['location_name' => 'Maintenance Shop', 'description' => 'Repair and maintenance area', 'parent_id' => 1],
        ];
        foreach ($locations as $loc) {
            DB::table('locations')->updateOrInsert(
                ['location_name' => $loc['location_name']],
                array_merge($loc, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // Ensure asset type 'Generator' exists and get its id
        DB::table('asset_types')->updateOrInsert(
            ['type_name' => 'Generator'],
            ['description' => 'Generator asset type', 'created_at' => now(), 'updated_at' => now()]
        );
        $generatorTypeId = DB::table('asset_types')->where('type_name', 'Generator')->value('id');

        // Assets (locations must exist)
        $assets = [
            ['asset_name' => 'U#1 Generator', 'description' => 'Unit 1 Generator', 'location_id' => 2, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
            ['asset_name' => 'U#2 Generator', 'description' => 'Unit 2 Generator', 'location_id' => 2, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
            ['asset_name' => 'U#3 Generator', 'description' => 'Unit 3 Generator', 'location_id' => 2, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
            ['asset_name' => 'U#4 Generator', 'description' => 'Unit 4 Generator', 'location_id' => 2, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
        ];

        foreach ($assets as $a) {
            DB::table('assets')->updateOrInsert(
                ['asset_name' => $a['asset_name']],
                array_merge($a, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // Global configurations
        $configs = [
            ['key' => 'auto_shift_generation', 'value' => 'false'],
            ['key' => 'digit_padding', 'value' => '6'],
            ['key' => 'forced_maintenance', 'value' => 'false'],
            ['key' => 'wo_deadline_days', 'value' => '7'],
        ];
        foreach ($configs as $c) {
            DB::table('global_configurations')->updateOrInsert(
                ['key' => $c['key']],
                ['value' => $c['value'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Permissions
        $permissions = [
            ['name'=>'View Dashboard','permission_key'=>'dashboard.view','controller'=>'DashboardController','method'=>'GET'],
            ['name'=>'View Users','permission_key'=>'users.view','controller'=>'UserController','method'=>'GET'],
            ['name'=>'Create Users','permission_key'=>'users.create','controller'=>'UserController','method'=>'POST'],
            ['name'=>'Edit Users','permission_key'=>'users.edit','controller'=>'UserController','method'=>'PUT'],
            ['name'=>'Delete Users','permission_key'=>'users.delete','controller'=>'UserController','method'=>'DELETE'],
            ['name'=>'View Roles','permission_key'=>'roles.view','controller'=>'RoleController','method'=>'GET'],
            ['name'=>'Create Roles','permission_key'=>'roles.create','controller'=>'RoleController','method'=>'POST'],
            ['name'=>'Edit Roles','permission_key'=>'roles.edit','controller'=>'RoleController','method'=>'PUT'],
            ['name'=>'Delete Roles','permission_key'=>'roles.delete','controller'=>'RoleController','method'=>'DELETE'],
            ['name'=>'View Departments','permission_key'=>'departments.view','controller'=>'DepartmentController','method'=>'GET'],
            ['name'=>'Create Departments','permission_key'=>'departments.create','controller'=>'DepartmentController','method'=>'POST'],
            ['name'=>'Edit Departments','permission_key'=>'departments.edit','controller'=>'DepartmentController','method'=>'PUT'],
            ['name'=>'Delete Departments','permission_key'=>'departments.delete','controller'=>'DepartmentController','method'=>'DELETE'],
            ['name'=>'View Stock Reports','permission_key'=>'reports.view','controller'=>'ReportController','method'=>'GET'],
            ['name'=>'View Inventory Charts','permission_key'=>'charts.view','controller'=>'InventoryChartsController','method'=>'GET'],
            ['name'=>'View Admin Roster','permission_key'=>'roster.view_admin','controller'=>'RosterController','method'=>'GET'],
            ['name'=>'Manage Shift Templates','permission_key'=>'roster.templates.manage','controller'=>'RosterController','method'=>'GET'],
            ['name'=>'Process Swap Requests','permission_key'=>'roster.requests.manage','controller'=>'SwapController','method'=>'GET'],
            ['name'=>'View Calendar','permission_key'=>'roster.calendar.view','controller'=>'RosterController','method'=>'GET'],
            ['name'=>'Assign Roster Users','permission_key'=>'roster.assign','controller'=>'RosterController','method'=>'POST'],
            ['name'=>'Generate Roster Slots','permission_key'=>'roster.generate','controller'=>'RosterController','method'=>'POST'],
            ['name'=>'Bulk Propagate Roster','permission_key'=>'roster.bulk_propagate','controller'=>'RosterController','method'=>'POST'],
            ['name'=>'View System Health','permission_key'=>'system_health.view','controller'=>'SystemHealthController','method'=>'GET'],
            ['name'=>'Create System Health','permission_key'=>'system_health.create','controller'=>'SystemHealthController','method'=>'POST'],
            ['name'=>'Edit System Health','permission_key'=>'system_health.edit','controller'=>'SystemHealthController','method'=>'PUT'],
            ['name'=>'View System Health Templates','permission_key'=>'system_health.templates.view','controller'=>'SystemHealthTemplateController','method'=>'GET'],
            ['name'=>'Create System Health Templates','permission_key'=>'system_health.templates.create','controller'=>'SystemHealthTemplateController','method'=>'POST'],
            ['name'=>'Edit System Health Templates','permission_key'=>'system_health.templates.edit','controller'=>'SystemHealthTemplateController','method'=>'PUT'],
            ['name'=>'Delete System Health Templates','permission_key'=>'system_health.templates.delete','controller'=>'SystemHealthTemplateController','method'=>'DELETE'],
            ['name'=>'View System Logs','permission_key'=>'system_logs.view','controller'=>'SystemLogController','method'=>'GET'],
            ['name'=>'Create System Logs','permission_key'=>'system_logs.create','controller'=>'SystemLogController','method'=>'POST'],
            ['name'=>'View System Log History','permission_key'=>'system_logs.history.view','controller'=>'SystemLogController','method'=>'GET'],
            ['name'=>'View Personal Schedule','permission_key'=>'roster.my_schedule','controller'=>'RosterController','method'=>'GET'],
            ['name'=>'Request Shift Swap','permission_key'=>'roster.swap_request','controller'=>'SwapController','method'=>'POST'],
            ['name'=>'Create Corrective Work Order','permission_key'=>'work_orders.create','controller'=>'WorkOrderController','method'=>'GET'],
        ];

        foreach ($permissions as $p) {
            DB::table('permissions')->updateOrInsert(
                ['permission_key' => $p['permission_key']],
                array_merge($p, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}

