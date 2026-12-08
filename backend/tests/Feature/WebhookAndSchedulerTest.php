<?php

use App\Domain\Finance\Models\FeeType;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Resident\Models\Household;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use App\Support\RtEngineClient;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Support\Str;

it('verifies internal HMAC on payment webhook and handles idempotency', function (): void {
    config()->set('services.rt_engine.hmac_secret', 'test-hmac-secret-123');

    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-WH',
        'name' => 'RT 01 Webhook',
        'status' => 'active',
    ]);

    $household = Household::query()->create([
        'tenant_id' => $tenant->id,
        'kk_number_enc' => '3201010101900077',
        'kk_hash' => Household::hashKk('3201010101900077'),
        'address' => 'Jl. Kenanga No. 1',
    ]);

    $feeType = FeeType::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Iuran Keamanan',
        'amount' => 75000,
    ]);

    $invoice = Invoice::query()->create([
        'tenant_id' => $tenant->id,
        'household_id' => $household->id,
        'fee_type_id' => $feeType->id,
        'period' => '2026-12',
        'amount' => 75000,
        'due_date' => '2026-12-20',
    ]);

    $payload = [
        'gateway_ref' => 'MID-REF-001',
        'invoice_id' => $invoice->id,
        'method' => 'qris',
        'amount' => 75000,
        'status' => 'paid',
    ];
    $json = (string) json_encode($payload);
    $ts = now()->timestamp;
    $nonce = (string) Str::uuid7();
    $sig = RtEngineClient::sign('test-hmac-secret-123', $ts, $nonce, $json);

    // Invalid signature rejected
    $this->postJson('/api/v1/webhooks/payment', $payload, [
        'X-Timestamp' => (string) $ts,
        'X-Nonce' => $nonce,
        'X-Signature' => 'deadbeef',
    ])->assertUnauthorized();

    // Valid signature accepted
    $this->call('POST', '/api/v1/webhooks/payment', [], [], [], [
        'HTTP_X_TIMESTAMP' => (string) $ts,
        'HTTP_X_NONCE' => $nonce,
        'HTTP_X_SIGNATURE' => $sig,
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ], $json)->assertCreated();

    expect($invoice->fresh()?->status)->toBe('paid');

    // Replaying exact same nonce is blocked as replay attack (401)
    $this->call('POST', '/api/v1/webhooks/payment', [], [], [], [
        'HTTP_X_TIMESTAMP' => (string) $ts,
        'HTTP_X_NONCE' => $nonce,
        'HTTP_X_SIGNATURE' => $sig,
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ], $json)->assertUnauthorized();

    // Retrying with a fresh nonce and same gateway_ref is idempotent (200 OK)
    $freshNonce = (string) Str::uuid7();
    $freshSig = RtEngineClient::sign('test-hmac-secret-123', $ts, $freshNonce, $json);
    $this->call('POST', '/api/v1/webhooks/payment', [], [], [], [
        'HTTP_X_TIMESTAMP' => (string) $ts,
        'HTTP_X_NONCE' => $freshNonce,
        'HTTP_X_SIGNATURE' => $freshSig,
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ], $json)->assertOk();
});

it('restricts Tailwind admin panel access to management roles', function (): void {
    $this->seed(RoleAndPermissionSeeder::class);

    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT03-FIL',
        'name' => 'RT 03 Admin',
        'status' => 'active',
    ]);

    $warga = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Warga',
        'email' => 'warga-adm@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $warga->assignRole('warga');

    $ketua = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Ketua',
        'email' => 'ketua-adm@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketua->assignRole('ketua_rt');

    expect($warga->canAccessAdmin())->toBeFalse()
        ->and($ketua->canAccessAdmin())->toBeTrue();

    $this->get('/')->assertOk()->assertSee('RT Pro');
    $this->get('/admin/login')->assertOk();
    $this->actingAs($warga)->get('/admin')->assertForbidden();
    $this->actingAs($ketua)->get('/admin')->assertOk()->assertSee('Ringkasan Operasional');
});

it('generates monthly invoices idempotently', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT02-INV',
        'name' => 'RT 02 Inv',
        'status' => 'active',
    ]);

    Household::query()->create([
        'tenant_id' => $tenant->id,
        'kk_number_enc' => '3201010101900066',
        'kk_hash' => Household::hashKk('3201010101900066'),
        'address' => 'Jl. Mawar No. 2',
        'status' => 'active',
    ]);

    FeeType::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Iuran Kebersihan',
        'amount' => 40000,
        'period' => 'monthly',
        'is_active' => true,
    ]);

    $this->artisan('rtpro:generate-invoices', ['--period' => '2026-12'])
        ->assertExitCode(0);

    expect(Invoice::query()->withoutGlobalScope('tenant')->count())->toBe(1);

    // Running again for the same period must not duplicate
    $this->artisan('rtpro:generate-invoices', ['--period' => '2026-12'])
        ->assertExitCode(0);

    expect(Invoice::query()->withoutGlobalScope('tenant')->count())->toBe(1);
});
