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
        Schema::create('work_order_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('preventive_work_order');
            $table->foreignId('form_id')->constrained('forms');
            $table->integer('form_version')->nullable();
            $table->boolean('is_required')->default(true);
            $table->jsonb('data')->default('{}');
            $table->foreignId('submitted_by_id')->nullable()->constrained('users');
            $table->timestamp('submitted_at')->nullable();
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
        Schema::dropIfExists('work_order_forms');
    }
};
