<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->text('kk_number_enc');
            $table->string('kk_hash', 64);
            $table->text('address');
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->enum('status', ['active', 'moved', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'kk_hash']);
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('residents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('household_id')->nullable()->constrained('households')->nullOnDelete();
            $table->text('nik_enc');
            $table->string('nik_hash', 64);
            $table->string('name');
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->string('religion', 30)->nullable();
            $table->string('marital_status', 30)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('education', 50)->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->string('family_relation', 40)->nullable();
            $table->enum('residence_status', ['tetap', 'kontrak', 'kos'])->default('tetap');
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_disabled')->default(false);
            $table->string('nationality', 10)->default('WNI');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'nik_hash']);
            $table->index(['tenant_id', 'name']);
            $table->index(['tenant_id', 'is_active']);
        });

        Schema::create('resident_mutations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('resident_id')->constrained('residents')->cascadeOnDelete();
            $table->enum('type', ['datang', 'pindah', 'lahir', 'meninggal']);
            $table->date('mutation_date');
            $table->text('notes')->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tenant_id', 'resident_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resident_mutations');
        Schema::dropIfExists('residents');
        Schema::dropIfExists('households');
    }
};
