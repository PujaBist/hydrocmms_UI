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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            // Link to Tenant
            $table->foreignId('client_id')->constrained()->onDelete('cascade');

            // Subtenant Specifics
            $table->string('name');
            $table->string('admin_email')->unique();
            // Hardware Details
            $table->string('hardware_id')->unique();
            $table->string('os');
            $table->string('mac_address')->unique();
            $table->string('cpu_id')->unique();
            $table->string('motherboard_serial')->unique();
            // Subscription Details
            $table->date('subscription_start');
            $table->date('subscription_ends');

            // We need a domain slug to generate the subdomain
            $table->string('slug')->unique();

            // Database name for this subtenant
            $table->string('database')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
