<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->string('name');
            $table->longText('body');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        Schema::create('letter_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('name');
            $table->json('fields')->nullable();
            $table->foreignUuid('template_id')->nullable()->constrained('letter_templates')->nullOnDelete();
            $table->unsignedBigInteger('fee')->default(0);
            $table->boolean('requires_approval')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['tenant_id', 'code']);
        });

        Schema::create('letter_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('number')->nullable();
            $table->foreignUuid('type_id')->constrained('letter_types')->restrictOnDelete();
            $table->foreignUuid('resident_id')->constrained('residents')->cascadeOnDelete();
            $table->foreignUuid('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('data')->nullable();
            $table->enum('status', ['draft', 'submitted', 'verified', 'approved', 'rejected', 'issued'])->default('draft');
            $table->string('pdf_path')->nullable();
            $table->string('pdf_sha256', 64)->nullable();
            $table->string('verify_token', 64)->nullable()->unique();
            $table->foreignUuid('signed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'status']);
            $table->unique(['tenant_id', 'number']);
        });

        Schema::create('letter_approvals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('letter_requests')->cascadeOnDelete();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', ['submitted', 'verified', 'approved', 'rejected', 'issued']);
            $table->text('note')->nullable();
            $table->timestamp('acted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_approvals');
        Schema::dropIfExists('letter_requests');
        Schema::dropIfExists('letter_types');
        Schema::dropIfExists('letter_templates');
    }
};
