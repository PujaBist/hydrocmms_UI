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
        Schema::create('damage_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_number')->nullable();
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->foreignId('reported_by_id')->constrained('users');
            $table->foreignId('approved_by_id')->nullable()->constrained('users');
            // Originally: public.damage_report_status_enum
            $table->string('status')->default('pending');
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
        Schema::dropIfExists('damage_reports');
    }
};
