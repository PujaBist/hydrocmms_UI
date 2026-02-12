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
        Schema::create('work_order_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('location_id')->constrained('locations');
            $table->foreignId('asset_id')->constrained('assets');
            $table->boolean('billable')->default(false);
            $table->date('schedule_start')->nullable();
            $table->integer('crew_size')->default(1);
            $table->decimal('estimated_manpower_hours', 10, 2)->default(1.00);
            // Originally: public.work_order_template_priority_enum
            $table->string('priority')->default('p2-Normal');
            // Originally: public.work_order_template_status_enum
            $table->string('status')->default('active');
            $table->boolean('pause_generation')->default(false);
            // Originally: public.work_order_template_schedule_type_enum
            $table->string('schedule_type')->default('day');
            $table->integer('schedule_interval')->default(1);
            $table->text('instructions')->nullable();
            $table->text('safety_measures')->nullable();
            $table->text('comments')->nullable();
            $table->string('sub_code')->nullable();
            $table->timestamp('first_start')->nullable();
            $table->timestamp('last_generated')->nullable();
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
        Schema::dropIfExists('work_order_templates');
    }
};
