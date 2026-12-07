<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('reported_by')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('phone', 20)->nullable();
            $table->string('purpose');
            $table->string('host_address');
            $table->timestamp('arrived_at');
            $table->timestamp('expected_leave_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->string('qr_token', 64)->nullable()->unique();
            $table->timestamps();

            $table->index(['tenant_id', 'arrived_at']);
        });

        Schema::create('patrol_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->date('patrol_date');
            $table->string('shift', 30)->default('malam');
            $table->foreignUuid('assigned_user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['scheduled', 'completed', 'swapped', 'absent'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'patrol_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patrol_schedules');
        Schema::dropIfExists('guests');
    }
};
