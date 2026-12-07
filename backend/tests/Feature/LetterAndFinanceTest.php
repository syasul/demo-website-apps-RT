<?php

use App\Domain\Finance\Models\CashAccount;
use App\Domain\Finance\Models\CashTransaction;
use App\Domain\Finance\Models\FeeType;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Letter\Models\LetterType;
use App\Domain\Resident\Models\Household;
use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LetterTypeSeeder;
use Database\Seeders\RoleAndPermissionSeeder;

beforeEach(function (): void {
    $this->seed([RoleAndPermissionSeeder::class, LetterTypeSeeder::class]);
});

it('completes letter request workflow and verifies publicly', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-TEST',
        'name' => 'RT 01 Test',
        'status' => 'active',
    ]);

    $warga = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Warga',
        'email' => 'warga-l@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $warga->assignRole('warga');

    $ketua = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Ketua RT',
        'email' => 'ketua-l@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketua->assignRole('ketua_rt');

    $resident = Resident::query()->create([
        'tenant_id' => $tenant->id,
        'nik_enc' => '3201010101900099',
        'nik_hash' => Resident::hashNik('3201010101900099'),
        'name' => 'Budi',
        'gender' => 'L',
    ]);

    $type = LetterType::query()->where('code', 'DOMISILI')->firstOrFail();

    $draft = $this->actingAs($warga)->postJson('/api/v1/letters', [
        'type_id' => $type->id,
        'resident_id' => $resident->id,
        'data' => ['keperluan' => 'Melamar pekerjaan'],
    ])->assertCreated();

    $letterId = $draft->json('data.id');

    $this->actingAs($warga)
        ->postJson("/api/v1/letters/{$letterId}/submit")
        ->assertOk()
        ->assertJsonPath('data.status', 'submitted');

    $approved = $this->actingAs($ketua)
        ->postJson("/api/v1/letters/{$letterId}/approve")
        ->assertOk()
        ->assertJsonPath('data.status', 'issued');

    $verifyToken = $approved->json('data.verify_token');
    expect($approved->json('data.number'))->toContain('DOMISILI/RT01-TEST');

    // Public verification without authentication
    $this->getJson("/api/verify/{$verifyToken}")
        ->assertOk()
        ->assertJsonPath('data.valid', true)
        ->assertJsonPath('data.resident_name', 'Budi');
});

it('records invoice payment into cashbook and enforces cash transaction immutability', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT02-FIN',
        'name' => 'RT 02 Fin',
        'status' => 'active',
    ]);

    $bendahara = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Bendahara',
        'email' => 'bendahara-f@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $bendahara->assignRole('bendahara');

    $household = Household::query()->create([
        'tenant_id' => $tenant->id,
        'kk_number_enc' => '3201010101900088',
        'kk_hash' => Household::hashKk('3201010101900088'),
        'address' => 'Jl. Melati No. 5',
    ]);

    $feeType = FeeType::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Iuran Bulanan',
        'amount' => 50000,
    ]);

    $account = CashAccount::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Kas Tunai',
        'balance' => 0,
    ]);

    $invoice = Invoice::query()->create([
        'tenant_id' => $tenant->id,
        'household_id' => $household->id,
        'fee_type_id' => $feeType->id,
        'period' => '2026-12',
        'amount' => 50000,
        'due_date' => '2026-12-10',
    ]);

    $this->actingAs($bendahara)
        ->postJson("/api/v1/invoices/{$invoice->id}/pay", [
            'method' => 'cash',
            'account_id' => $account->id,
        ])
        ->assertCreated();

    $this->actingAs($bendahara)
        ->getJson('/api/v1/reports/cash')
        ->assertOk()
        ->assertJsonPath('data.total_income', 50000)
        ->assertJsonPath('data.total_balance', 50000);

    $tx = CashTransaction::query()->withoutGlobalScope('tenant')->firstOrFail();
    expect(fn () => $tx->update(['amount' => 1]))->toThrow(LogicException::class)
        ->and(fn () => $tx->delete())->toThrow(LogicException::class);
});

it('seeds demo data and passes deep health check', function (): void {
    $this->seed(DatabaseSeeder::class);

    $this->getJson('/api/health/deep')
        ->assertOk()
        ->assertJsonPath('status', 'ok');
});
