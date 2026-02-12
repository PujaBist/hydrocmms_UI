<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use App\Models\User;
use Filament\Actions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Filament\Resources\Pages\CreateRecord;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;
    protected function afterCreate(): void
    {
        $tenant = $this->record;

        // Use the 'database' field from the form as the database name.
        $dbName = $tenant->database;

        // Get the current application's database user from the default connection.
        $defaultConnection = config('database.default');
        $dbUser = config("database.connections.{$defaultConnection}.username");
        $dbHost = config("database.connections.{$defaultConnection}.host");

        // Create the database.
        DB::statement("CREATE DATABASE `{$dbName}`");

        // Grant privileges to the existing application user for the specified host.
        DB::statement("GRANT ALL PRIVILEGES ON `{$dbName}`.* TO '{$dbUser}'@'{$dbHost}'");
        DB::statement("FLUSH PRIVILEGES");

        // Temporarily set the 'tenant' connection to the new database
        config(['database.connections.tenant.database' => $dbName]);

        // Purge the connection cache and reconnect to ensure the new config is used.
        DB::purge('tenant');
        DB::reconnect('tenant');

        // Run the tenant-specific migrations.
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true, // Use --force for non-interactive execution.
        ]);

        // Create the admin user in the new tenant's database.
        User::on('tenant')->create([
            'name' => 'Admin',
            'email' => $tenant->admin_email,
            'email_verified_at' => now(),
            'display_name' => $tenant->name,
            'password' => Hash::make('password'),
        ]);
    }
}
