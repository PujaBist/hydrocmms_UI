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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->nullable();
            $table->text('description')->nullable();
            $table->date('bill_date');
            $table->decimal('bill_amount', 10, 2);
            // Originally: public.payment_method_enum
            $table->string('payment_method')->default('cash');
            $table->string('bank_name')->nullable();
            $table->string('cheque_number')->nullable();
            $table->string('image_path')->nullable();
            $table->foreignId('entry_by')->constrained('users');
            $table->foreignId('checked_by')->nullable()->constrained('users');
            // Originally: public.receipt_status_enum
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
        Schema::dropIfExists('receipts');
    }
};
