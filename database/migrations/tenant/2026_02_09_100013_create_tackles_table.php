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
        Schema::create('tackles', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_code')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->foreignId('location_id')->nullable()->constrained('locations');
            $table->foreignId('inventory_type_id')->nullable()->constrained('inventory_types');
            // Originally: public.tackle_type_enum
            $table->string('tackle_type');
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
        Schema::dropIfExists('tackles');
    }
};
