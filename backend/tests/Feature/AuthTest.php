<?php

use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;

beforeEach(function (): void {
    $this->seed(RoleAndPermissionSeeder::class);
});

it('registers a warga with pending status using tenant code', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-RW05',
        'name' => 'RT 01 RW 05 Sukamaju',
        'status' => 'active',
    ]);

    $response = $this->postJson('/api/v1/auth/register', [
        'tenant_code' => 'RT01-RW05',
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.tenant_id', $tenant->id);
});

it('blocks login for pending user and allows active user', function (): void {
    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT02-RW05',
        'name' => 'RT 02 RW 05 Sukamaju',
        'status' => 'active',
    ]);

    $user = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Siti Aminah',
        'email' => 'siti@example.com',
        'password' => 'Password123!',
        'status' => 'pending',
    ]);
    $user->assignRole('warga');

    $this->postJson('/api/v1/auth/login', [
        'identifier' => 'siti@example.com',
        'password' => 'Password123!',
        'device_name' => 'Pixel 8',
    ])->assertForbidden()->assertJsonPath('success', false);

    $user->update(['status' => 'active']);

    $loginResponse = $this->postJson('/api/v1/auth/login', [
        'identifier' => 'siti@example.com',
        'password' => 'Password123!',
        'device_name' => 'Pixel 8',
    ]);

    $loginResponse->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['token', 'user' => ['id', 'tenant_id', 'roles', 'permissions']]]);
});
