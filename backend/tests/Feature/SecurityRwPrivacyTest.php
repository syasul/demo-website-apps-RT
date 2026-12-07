<?php

use App\Domain\Finance\Models\CashAccount;
use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;

beforeEach(function (): void {
    $this->seed(RoleAndPermissionSeeder::class);
});

it('records guests and swaps patrol schedules', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-SEC',
        'name' => 'RT 01 Security',
        'status' => 'active',
    ]);

    $satpam = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Pak Satpam',
        'email' => 'satpam@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $satpam->assignRole('petugas_keamanan');

    $warga2 = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Warga Pengganti',
        'email' => 'warga2@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $warga2->assignRole('warga');

    $this->actingAs($satpam)->postJson('/api/v1/guests', [
        'name' => 'Tamu Menginap',
        'purpose' => 'Kunjungan keluarga',
        'host_address' => 'Blok A No. 3',
    ])->assertCreated()->assertJsonPath('data.name', 'Tamu Menginap');

    $schedule = $this->actingAs($satpam)->postJson('/api/v1/patrol-schedules', [
        'patrol_date' => '2026-12-10',
        'assigned_user_id' => $satpam->id,
    ])->assertCreated();

    $scheduleId = $schedule->json('data.id');

    $this->actingAs($satpam)->postJson("/api/v1/patrol-schedules/{$scheduleId}/swap", [
        'replacement_user_id' => $warga2->id,
    ])->assertOk()->assertJsonPath('data.status', 'swapped');
});

it('aggregates child RT metrics for ketua RW', function (): void {
    $rw = Tenant::query()->create([
        'type' => 'rw',
        'code' => 'RW09',
        'name' => 'RW 09',
        'status' => 'active',
    ]);

    $rt1 = Tenant::query()->create([
        'parent_tenant_id' => $rw->id,
        'type' => 'rt',
        'code' => 'RT01-RW09',
        'name' => 'RT 01',
        'status' => 'active',
    ]);

    $ketuaRw = User::query()->create([
        'tenant_id' => $rw->id,
        'name' => 'Ketua RW',
        'email' => 'rw@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketuaRw->assignRole('ketua_rw');

    Resident::query()->create([
        'tenant_id' => $rt1->id,
        'nik_enc' => '3201010101900111',
        'nik_hash' => Resident::hashNik('3201010101900111'),
        'name' => 'Warga RT 1',
        'gender' => 'L',
    ]);

    CashAccount::query()->create([
        'tenant_id' => $rt1->id,
        'name' => 'Kas RT 1',
        'balance' => 250000,
    ]);

    $this->actingAs($ketuaRw)
        ->getJson('/api/v1/rw/summary')
        ->assertOk()
        ->assertJsonPath('data.rt_count', 1)
        ->assertJsonPath('data.total_residents', 1)
        ->assertJsonPath('data.total_cash_balance', 250000);
});

it('exports and anonymizes user data under UU PDP', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-PDP',
        'name' => 'RT 01 PDP',
        'status' => 'active',
    ]);

    $user = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Andi PDP',
        'email' => 'andi-pdp@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $user->assignRole('warga');

    $this->actingAs($user)
        ->getJson('/api/v1/me/export')
        ->assertOk()
        ->assertJsonPath('data.user.email', 'andi-pdp@example.com');

    $this->actingAs($user)
        ->deleteJson('/api/v1/me')
        ->assertOk();

    $deleted = User::withTrashed()->find($user->id);
    expect($deleted?->email)->toBeNull()
        ->and($deleted?->name)->toBe('Deleted User')
        ->and($deleted?->trashed())->toBeTrue();
});
