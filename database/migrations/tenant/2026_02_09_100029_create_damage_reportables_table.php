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
        Schema::create('damage_reportables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('damage_report_id')->constrained('damage_reports')->onDelete('cascade');
            // Originally: public.inventory_category_enum
            $table->string('reportable_type');
            $table->unsignedBigInteger('reportable_id');
            $table->integer('qty');
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('damage_reportables');
    }
};
