<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('shift_templates')) {
            Schema::create('shift_templates', function (Blueprint $table) {
                // Use signed integer autoincrement primary key to match existing SQL dump
                $table->integer('id', true);
                $table->string('name')->unique();
                $table->string('start_time', 5);
                $table->string('end_time', 5);
                $table->date('start_date');
                $table->date('end_date');
                $table->boolean('is_active')->default(true);
                $table->string('remote_reference_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            // Insert a few sensible defaults so UI has data to display
            DB::table('shift_templates')->insert([
                ['name' => 'Morning', 'start_time' => '08:00', 'end_time' => '16:00', 'start_date' => now()->toDateString(), 'end_date' => '2099-12-31', 'is_active' => true],
                ['name' => 'Evening', 'start_time' => '16:00', 'end_time' => '00:00', 'start_date' => now()->toDateString(), 'end_date' => '2099-12-31', 'is_active' => true],
                ['name' => 'Night',   'start_time' => '00:00', 'end_time' => '08:00', 'start_date' => now()->toDateString(), 'end_date' => '2099-12-31', 'is_active' => true],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_templates');
    }
};
