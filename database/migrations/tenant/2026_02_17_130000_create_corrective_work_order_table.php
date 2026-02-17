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
        Schema::create('corrective_work_order', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->foreignId('observed_by_id')->nullable()->constrained('users');
            $table->timestamp('fault_date')->nullable();
            $table->string('priority')->default('normal');
            $table->foreignId('assigned_to_id')->nullable()->constrained('users');
            $table->foreignId('location_id')->nullable()->constrained('locations');
            $table->foreignId('sub_location_id')->nullable()->constrained('locations');
            $table->foreignId('asset_id')->nullable()->constrained('assets');
            $table->text('description')->nullable();
            $table->text('instruction')->nullable();
            $table->text('safety_measures')->nullable();
            $table->string('status')->default('open');
            $table->boolean('sync')->default(false);
            $table->string('remote_reference_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corrective_work_order');
    }
};
