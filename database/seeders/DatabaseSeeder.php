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
        // User roles & departments + seed users with full data
        $departments = [
            ['name' => 'Admin', 'description' => 'Administration'],
            ['name' => 'Maintenance', 'description' => 'Maintenance department'],
            ['name' => 'Operations', 'description' => 'Operations department'],
            ['name' => 'Warehouse', 'description' => 'Warehouse & stores'],
        ];
        foreach ($departments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['name' => $dept['name']],
                array_merge($dept, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $roles = [
            ['name' => 'Administrator', 'description' => 'Full system access'],
            ['name' => 'Technician', 'description' => 'Field technician'],
            ['name' => 'Supervisor', 'description' => 'Supervisor / Team lead'],
            ['name' => 'Planner', 'description' => 'Planner / Scheduler'],
            ['name' => 'Viewer', 'description' => 'Read-only user'],
        ];
        foreach ($roles as $r) {
            DB::table('roles')->updateOrInsert(
                ['name' => $r['name']],
                array_merge($r, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $users = [
            [
                'name' => 'admin',
                // 'display_name' => 'Test Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                // 'phone' => '+10000000001',
                // 'department' => 'Admin',
                'roles' => ['Administrator'],
            ],
            [
                'name' => 'jdoe',
                // 'display_name' => 'John Doe',
                'email' => 'jdoe@example.com',
                'password' => bcrypt('password'),
                // 'phone' => '+10000000002',
                // 'department' => 'Maintenance',
                'roles' => ['Technician'],
            ],
            [
                'name' => 'jsmith',
                // 'display_name' => 'Jane Smith',
                'email' => 'jsmith@example.com',
                'password' => bcrypt('password'),
                // 'phone' => '+10000000003',
                // 'department' => 'Maintenance',
                'roles' => ['Technician'],
            ],
            [
                'name' => 'supervisor',
                // 'display_name' => 'Supervisor One',
                'email' => 'supervisor@example.com',
                'password' => bcrypt('password'),
                // 'phone' => '+10000000004',
                // 'department' => 'Operations',
                'roles' => ['Supervisor'],
            ],
            [
                'name' => 'planner',
                // 'display_name' => 'Planner One',
                'email' => 'planner@example.com',
                'password' => bcrypt('password'),
                // 'phone' => '+10000000005',
                // 'department' => 'Operations',
                'roles' => ['Planner'],
            ],
            [
                'name' => 'viewer',
                // 'display_name' => 'Viewer User',
                'email' => 'viewer@example.com',
                'password' => bcrypt('password'),
                // 'phone' => '+10000000006',
                // 'department' => 'Warehouse',
                'roles' => ['Viewer'],
            ],
        ];

        foreach ($users as $u) {
            // $deptId = DB::table('departments')->where('name', $u['department'])->value('id');

            DB::table('users')->updateOrInsert(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    // 'display_name' => $u['display_name'],
                    'email_verified_at' => now(),
                    'password' => $u['password'],
                    // 'phone' => $u['phone'],
                    // 'department_id' => $deptId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $userId = DB::table('users')->where('email', $u['email'])->value('id');
            foreach ($u['roles'] as $roleName) {
                $roleId = DB::table('roles')->where('name', $roleName)->value('id');
                if ($roleId && $userId) {
                    DB::table('user_roles')->updateOrInsert(
                        ['user_id' => $userId, 'role_id' => $roleId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }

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
        // Assign assets to sublocations, not parent locations
        $assets = [
            ['asset_name' => 'U#1 Generator', 'description' => 'Unit 1 Generator', 'location_id' => 7, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
            ['asset_name' => 'U#2 Generator', 'description' => 'Unit 2 Generator', 'location_id' => 7, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
            ['asset_name' => 'U#3 Generator', 'description' => 'Unit 3 Generator', 'location_id' => 8, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
            ['asset_name' => 'U#4 Generator', 'description' => 'Unit 4 Generator', 'location_id' => 8, 'asset_condition' => 'active', 'asset_type_id' => $generatorTypeId],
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

        // Inventory types (idempotent)
        $inventoryTypes = [
            ['type_name' => 'General Spares', 'description' => 'General purpose spares', 'type' => 'spares', 'min_stock' => 10],
            ['type_name' => 'Power Tools', 'description' => 'Electric and pneumatic tools', 'type' => 'tools', 'min_stock' => 5],
            ['type_name' => 'Safety Equipment', 'description' => 'PPE and safety gear', 'type' => 'equipments', 'min_stock' => 20],
            ['type_name' => 'Office Supplies', 'description' => 'Stationery and office items', 'type' => 'extra_items', 'min_stock' => 50],
            ['type_name' => 'Fluid', 'description' => 'Liquid Materials', 'type' => 'consumables', 'min_stock' => 50],
            ['type_name' => 'Hand Tools', 'description' => 'Hand Tools', 'type' => 'tools', 'min_stock' => 50],
            ['type_name' => 'Power Tools (alt)', 'description' => 'Power Tools', 'type' => 'tools', 'min_stock' => 50],
            ['type_name' => 'Electric Equipment', 'description' => 'Electric Equipment', 'type' => 'equipments', 'min_stock' => 50],
            ['type_name' => 'Water Equipment', 'description' => 'Water Equipment', 'type' => 'equipments', 'min_stock' => 50],
        ];

        foreach ($inventoryTypes as $it) {
            DB::table('inventory_types')->updateOrInsert(
                ['type_name' => $it['type_name']],
                array_merge($it, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // Seed one sample Consumable, ExtraItem, Tackle and Spare (idempotent)
        $mainLocationId = DB::table('locations')->where('location_name', 'Main Warehouse')->value('id');
        $consumableTypeId = DB::table('inventory_types')->where('type_name', 'Fluid')->value('id') ?: DB::table('inventory_types')->value('id');
        $spareTypeId = DB::table('inventory_types')->where('type_name', 'General Spares')->value('id') ?: DB::table('inventory_types')->value('id');
        $tackleTypeId = DB::table('inventory_types')->where('type_name', 'Hand Tools')->value('id') ?: DB::table('inventory_types')->value('id');
        $extraItemTypeId = DB::table('inventory_types')->where('type_name', 'Office Supplies')->value('id') ?: DB::table('inventory_types')->value('id');

        DB::table('consumables')->updateOrInsert(
            ['name' => 'Engine Oil 20W-50'],
            [
                'maker' => 'Acme Oils',
                'inventory_code' => 'CON-ENG-OIL-2050',
                'description' => 'Engine oil suitable for generator engines',
                'location_id' => $mainLocationId,
                'inventory_type_id' => $consumableTypeId,
               
                'price' => 25.00,
                'min_stock' => 10,
                'stock' => 50,
                'unit' => 'L',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('extra_items')->updateOrInsert(
            ['name' => 'Hydraulic Seal Kit'],
            [
                'description' => 'Seal kit for hydraulic pumps',
                'inventory_code' => 'EXT-SEAL-KIT-01',
                'location_id' => $mainLocationId,
                'inventory_type_id' => $extraItemTypeId,
                'price' => 12.50,
                'min_stock' => 5,
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('tackles')->updateOrInsert(
            ['name' => 'Cordless Drill'],
            [
                'inventory_code' => 'TAC-CORD-DRILL-01',
                'description' => '18V cordless drill with battery and charger',
                'location_id' => $mainLocationId,
                'inventory_type_id' => $tackleTypeId,
                'tackle_type' => 'tools',
                'min_stock' => 1,
                'stock' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('spares')->updateOrInsert(
            ['name' => 'Filter Element'],
            [
                'maker' => 'FilterCo',
                'inventory_code' => 'SPR-FILTER-001',
                'description' => 'Primary engine oil filter element',
                'location_id' => $mainLocationId,
                'inventory_type_id' => $spareTypeId,
               
                'price' => 8.75,
                'min_stock' => 5,
                'stock' => 30,
                'unit' => 'pcs',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Corrective Work Order Seed
        $generatorAssetId = DB::table('assets')->where('asset_name', 'U#1 Generator')->value('id');
        $siteAStoreRoomId = DB::table('locations')->where('location_name', 'Site A Store Room')->value('id');
        $jdoeId = DB::table('users')->where('email', 'jdoe@example.com')->value('id');
        $supervisorId = DB::table('users')->where('email', 'supervisor@example.com')->value('id');
        $cordlessDrillId = DB::table('tackles')->where('inventory_code', 'TAC-CORD-DRILL-01')->value('id');
        $engineOilId = DB::table('consumables')->where('inventory_code', 'CON-ENG-OIL-2050')->value('id');
        $filterElementId = DB::table('spares')->where('inventory_code', 'SPR-FILTER-001')->value('id');

        $resources = [
            'tools' => [
                ['tool_id' => $cordlessDrillId, 'id' => $cordlessDrillId, 'qty' => 1, 'name' => 'Cordless Drill'],
            ],
            'consumables' => [
                ['consumable_id' => $engineOilId, 'qty' => 2, 'name' => 'Engine Oil 20W-50'],
            ],
            'spares' => [
                ['item_id' => $filterElementId, 'qty' => 1, 'name' => 'Filter Element'],
            ],
        ];

        DB::table('corrective_work_order')->updateOrInsert(
            ['title' => 'Generator Unit 1 Engine Oil Leak'],
            [
                'title' => 'Generator Unit 1 Engine Oil Leak',
                'status' => 'open',
                'priority' => 'high',
                'description' => 'Generator Unit 1 is showing signs of oil leakage from the main engine block. Observed during morning inspection on 2026-02-18. Requires immediate attention to prevent engine damage.',
                'instruction' => 'Check oil levels and identify the source of leak. Replace gaskets or seals if necessary. Top up oil to recommended levels. Test generator for 30 minutes to ensure no further leaks.',
                'safety_measures' => 'Ensure generator is switched off and cooled down before inspection. Wear gloves and safety glasses. Dispose of old oil as per environmental regulations. Ensure proper ventilation in the work area.',
                'fault_date' => now(),
                'location_id' => $siteAStoreRoomId,
                'sub_location_id' => null,
                'asset_id' => $generatorAssetId,
                'observed_by_id' => $supervisorId,
                'assigned_to_id' => $jdoeId,
                'resources' => json_encode($resources),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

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

