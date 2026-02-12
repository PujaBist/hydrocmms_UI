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
        Schema::create('template_dispatchebles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('work_order_templates');
            // Originally: public.dispatcheble_type_enum
            $table->string('dispatcheble_type');
            $table->unsignedBigInteger('dispatcheble_id');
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
        Schema::dropIfExists('template_dispatchebles');
    }
};
