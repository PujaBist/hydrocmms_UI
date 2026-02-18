<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to handle the foreign key constraints properly
        \DB::statement('ALTER TABLE work_order_templates MODIFY COLUMN location_id BIGINT UNSIGNED NOT NULL');
        \DB::statement('ALTER TABLE work_order_templates MODIFY COLUMN asset_id BIGINT UNSIGNED NOT NULL');
        
        // Drop existing foreign keys 
        \DB::statement('ALTER TABLE work_order_templates DROP FOREIGN KEY IF EXISTS work_order_templates_location_id_foreign');
        \DB::statement('ALTER TABLE work_order_templates DROP FOREIGN KEY IF EXISTS work_order_templates_asset_id_foreign');
        
        // Add foreign key constraints
        \DB::statement('ALTER TABLE work_order_templates ADD CONSTRAINT work_order_templates_location_id_foreign FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE RESTRICT ON UPDATE CASCADE');
        \DB::statement('ALTER TABLE work_order_templates ADD CONSTRAINT work_order_templates_asset_id_foreign FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is a fix for a broken state, so we won't fully revert it
        // Just remove the foreign keys if needed
    }
};
