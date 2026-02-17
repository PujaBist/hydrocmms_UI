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
        // Schema::create('users', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name', 100);
        //     $table->string('display_name', 100);
        //     $table->string('email', 150)->unique();
        //     $table->string('phone', 20)->nullable();
        //     $table->timestamp('email_verified_at')->nullable();
        //     $table->string('password');
        //     $table->text('image_url')->nullable();
        //     $table->string('sign_url')->nullable();
        //     $table->string('reset_token')->nullable();
        //     $table->timestamp('reset_token_expires_at')->nullable();
        //     $table->boolean('sync')->default(false);
        //     $table->string('remote_reference_id', 100)->nullable()->unique();
        //     $table->softDeletes();
        //     $table->timestamps();
        //     $table->foreignId('department_id')->nullable()->constrained('departments');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
