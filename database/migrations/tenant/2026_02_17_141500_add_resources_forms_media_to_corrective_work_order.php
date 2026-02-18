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
        Schema::table('corrective_work_order', function (Blueprint $table) {
            if (! Schema::hasColumn('corrective_work_order', 'resources')) {
                $table->json('resources')->nullable();
            }

            if (! Schema::hasColumn('corrective_work_order', 'forms')) {
                $table->json('forms')->nullable();
            }

            if (! Schema::hasColumn('corrective_work_order', 'media')) {
                $table->json('media')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('corrective_work_order', function (Blueprint $table) {
            $table->dropColumn(['resources', 'forms', 'media']);
        });
    }
};
