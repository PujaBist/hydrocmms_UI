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
        Schema::create('store_returnables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_return_id')->constrained('store_returns');
            // Originally: public.inventory_category_enum
            $table->string('returnable_type');
            $table->unsignedBigInteger('returnable_id');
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
        Schema::dropIfExists('store_returnables');
    }
};
