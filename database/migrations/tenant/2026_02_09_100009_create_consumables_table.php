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
        Schema::create('consumables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('maker')->nullable();
            $table->string('inventory_code')->nullable();
            $table->string('msn_code')->nullable();
            $table->string('drawing_code')->nullable();
            $table->string('model_no')->nullable();
            $table->text('technical_specifications')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('location_id')->nullable()->constrained('locations');
            $table->foreignId('inventory_type_id')->nullable()->constrained('inventory_types');
            // Originally: public.consumable_type_enum
            $table->string('consumable_type');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->integer('min_stock')->default(0);
            $table->integer('stock')->default(0);
            $table->integer('stock_defective')->default(0);
            $table->string('unit', 50)->nullable();
            $table->timestamp('last_stocked')->nullable();
            $table->string('image_url')->nullable();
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
        Schema::dropIfExists('consumables');
    }
};
