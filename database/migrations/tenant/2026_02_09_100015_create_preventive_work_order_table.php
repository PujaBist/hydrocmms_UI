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
        Schema::create('preventive_work_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('work_order_templates');
            $table->foreignId('scheduled_by')->constrained('users');
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->foreignId('assigned_by')->nullable()->constrained('users');
            $table->foreignId('closed_by')->nullable()->constrained('users');
            $table->foreignId('rejected_by')->nullable()->constrained('users');
            $table->timestamp('schedule_start_date')->nullable();
            $table->timestamp('schedule_finish_date')->nullable();
            $table->timestamp('actual_start_date')->nullable();
            $table->timestamp('technical_close_date')->nullable();
            $table->timestamp('close_date')->nullable();
            $table->timestamp('rejected_at')->nullable();
            // Originally: public.work_order_status_enum
            $table->string('status')->default('created');
            $table->text('comments')->nullable();
            $table->text('rejection_reason')->nullable();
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
        Schema::dropIfExists('preventive_work_order');
    }
};
