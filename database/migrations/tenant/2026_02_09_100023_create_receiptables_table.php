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
        Schema::create('receiptables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('receipts');
            // Originally: public.inventory_category_enum
            $table->string('receiptable_type');
            $table->unsignedBigInteger('receiptable_id');
            $table->integer('qty');
            $table->decimal('price', 10, 2)->default(0.00);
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
        Schema::dropIfExists('receiptables');
    }
};
