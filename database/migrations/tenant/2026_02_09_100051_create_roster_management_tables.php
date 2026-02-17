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
        // 1) shift_requirements
        if (! Schema::hasTable('shift_requirements')) {
            Schema::create('shift_requirements', function (Blueprint $table) {
                $table->id();
                // shift_templates.id in this project uses INTEGER (existing SQL dump)
                // use integer() (signed) to match existing SERIAL primary keys
                $table->integer('shift_template_id');
                $table->foreign('shift_template_id')->references('id')->on('shift_templates')->onDelete('cascade');

                $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
                $table->integer('count')->default(1);
                $table->timestamps();
                $table->boolean('sync')->default(false);
                $table->string('remote_reference_id')->nullable();
            });
        }

        // 2) rosters
        if (! Schema::hasTable('rosters')) {
            Schema::create('rosters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('date');

                // shift_templates.id is INTEGER in the DB dump — use integer() (signed) to match
                $table->integer('shift_id');
                $table->foreign('shift_id')->references('id')->on('shift_templates')->onDelete('cascade');

                $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
                $table->text('duty')->default('General Duty');
                $table->string('remote_reference_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->boolean('sync')->default(false);

                // performance index for date queries
                $table->index('date', 'idx_roster_date');
            });
        }

        // 3) shift_change_requests
        if (! Schema::hasTable('shift_change_requests')) {
            Schema::create('shift_change_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('requester_id')->constrained('users')->onDelete('cascade');

                // roster PK in dump is INTEGER -> use integer() (signed) to match
                $table->integer('roster_id');
                $table->foreign('roster_id')->references('id')->on('rosters')->onDelete('cascade');

                // shift_templates.id is INTEGER in the DB dump
                $table->integer('target_shift_id')->nullable();
                $table->foreign('target_shift_id')->references('id')->on('shift_templates')->onDelete('cascade');

                // swap-with roster reference
                $table->integer('swap_with_roster_id')->nullable();
                $table->foreign('swap_with_roster_id')->references('id')->on('rosters')->onDelete('cascade');

                $table->text('reason');
                // use string enum-style column to keep migrations DB-agnostic
                $table->string('status')->default('PENDING');
                $table->text('admin_comment')->nullable();
                $table->string('remote_reference_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->boolean('sync')->default(false);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_change_requests');
        Schema::dropIfExists('rosters');
        Schema::dropIfExists('shift_requirements');
    }
};
