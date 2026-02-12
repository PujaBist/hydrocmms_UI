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
        Schema::create('extra_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('location_id')->nullable()->constrained('locations');
            $table->foreignId('inventory_type_id')->nullable()->constrained('inventory_types');
            $table->text('description')->nullable();
            $table->string('inventory_code')->nullable();
            $table->string('image_url')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);
            $table->integer('min_stock')->default(0);
            $table->integer('stock')->default(0);
            $table->integer('stock_defective')->default(0);
            $table->timestamp('last_stocked')->nullable();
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
        Schema::dropIfExists('extra_items');
    }
};
