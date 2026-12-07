<?php

use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Plan;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;

beforeEach(function (): void {
    $this->seed(RoleAndPermissionSeeder::class);
});

it('enforces max_residents plan quota and blocks suspended tenants', function (): void {
    $plan = Plan::query()->create([
        'code' => 'starter',
        'name' => 'Starter',
        'price_monthly' => 49000,
        'price_yearly' => 490000,
        'limits' => ['max_residents' => 1],
        'is_active' => true,
    ]);

    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT01-QUOTA',
        'name' => 'RT 01 Quota',
        'status' => 'active',
        'plan_id' => $plan->id,
    ]);

    $ketua = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Ketua Quota',
        'email' => 'ketua-quota@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $ketua->assignRole('ketua_rt');

    // First resident allowed
    $this->actingAs($ketua)->postJson('/api/v1/residents', [
        'nik' => '3201010101900201',
        'name' => 'Warga 1',
        'gender' => 'L',
    ])->assertCreated();

    // Second resident blocked (402 Payment Required)
    $this->actingAs($ketua)->postJson('/api/v1/residents', [
        'nik' => '3201010101900202',
        'name' => 'Warga 2',
        'gender' => 'P',
    ])->assertStatus(402);

    // Suspended tenant blocked on all API endpoints
    $tenant->update(['status' => 'suspended']);
    $this->actingAs($ketua)->getJson('/api/v1/residents')->assertStatus(402);

    expect(Resident::query()->withoutGlobalScope('tenant')->count())->toBe(1);
});

it('lists active plans and current tenant subscription', function (): void {
    $plan = Plan::query()->create([
        'code' => 'pro-test',
        'name' => 'Pro',
        'price_monthly' => 99000,
        'price_yearly' => 990000,
        'limits' => ['max_residents' => 500],
        'is_active' => true,
    ]);

    $tenant = Tenant::query()->create([
        'type' => 'rt',
        'code' => 'RT02-BILL',
        'name' => 'RT 02 Billing',
        'status' => 'active',
        'plan_id' => $plan->id,
    ]);

    $user = User::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Ketua Bill',
        'email' => 'ketua-bill@example.com',
        'password' => 'Password123!',
        'status' => 'active',
    ]);
    $user->assignRole('ketua_rt');

    $this->getJson('/api/v1/billing/plans')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->actingAs($user)
        ->getJson('/api/v1/billing/subscription')
        ->assertOk()
        ->assertJsonPath('data.plan.code', 'pro-test');
});
