<?php

use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;

beforeEach(function (): void {
    $this->seed(RoleAndPermissionSeeder::class);
});

it('isolates resident data between tenant A and tenant B', function (): void {
    $tenantA = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-A',
        'name' => 'RT 01 A',
        'status' => 'active',
    ]);

    $tenantB = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT02-B',
        'name' => 'RT 02 B',
        'status' => 'active',
    ]);

    $ketuaA = User::query()->create([
        'tenant_id' => $tenantA->id,
        'name' => 'Ketua A',
        'email' => 'ketua-a@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketuaA->assignRole('ketua_rt');

    $ketuaB = User::query()->create([
        'tenant_id' => $tenantB->id,
        'name' => 'Ketua B',
        'email' => 'ketua-b@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketuaB->assignRole('ketua_rt');

    $residentA = Resident::query()->create([
        'tenant_id' => $tenantA->id,
        'nik_enc' => '3201010101900001',
        'nik_hash' => Resident::hashNik('3201010101900001'),
        'name' => 'Warga Tenant A',
        'gender' => 'L',
    ]);

    // Tenant A can see its own resident
    $this->actingAs($ketuaA)
        ->getJson('/api/v1/residents')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Warga Tenant A');

    // Tenant B cannot list or view Tenant A's resident (even with spoofed header)
    $this->actingAs($ketuaB)
        ->withHeader('X-Tenant-Id', $tenantA->id)
        ->getJson('/api/v1/residents')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->actingAs($ketuaB)
        ->getJson("/api/v1/residents/{$residentA->id}")
        ->assertNotFound();
});

it('forbids warga from creating residents and masks NIK on view', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT03-C',
        'name' => 'RT 03 C',
        'status' => 'active',
    ]);

    $warga = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Warga Biasa',
        'email' => 'warga@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $warga->assignRole('warga');

    $this->actingAs($warga)
        ->postJson('/api/v1/residents', [
            'nik' => '3201010101900002',
            'name' => 'Test',
            'gender' => 'L',
        ])
        ->assertForbidden();

    $ketua = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Ketua RT',
        'email' => 'ketua@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketua->assignRole('ketua_rt');

    $createRes = $this->actingAs($ketua)
        ->postJson('/api/v1/residents', [
            'nik' => '3501010101900001',
            'name' => 'Ahmad',
            'gender' => 'L',
        ]);

    $createRes->assertCreated()
        ->assertJsonPath('data.masked_nik', '3501********0001');
});
