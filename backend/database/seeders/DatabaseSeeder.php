<?php

namespace Database\Seeders;

use App\Domain\Finance\Models\CashAccount;
use App\Domain\Finance\Models\FeeType;
use App\Domain\Resident\Models\Household;
use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Plan;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            LetterTypeSeeder::class,
        ]);

        $plan = Plan::query()->firstOrCreate(
            ['code' => 'pro'],
            [
                'name' => 'RT Pro',
                'price_monthly' => 99000,
                'price_yearly' => 990000,
                'limits' => ['max_residents' => 500, 'wa_credits' => 200],
                'is_active' => true,
            ],
        );

        $rw = Tenant::query()->firstOrCreate(
            ['code' => 'RW05-DEMO'],
            [
                'type' => 'rw',
                'name' => 'RW 05 Kelurahan Sukamaju (Demo)',
                'kota' => 'Bandung',
                'provinsi' => 'Jawa Barat',
                'status' => 'active',
                'plan_id' => $plan->id,
            ],
        );

        $rt = Tenant::query()->firstOrCreate(
            ['code' => 'RT01-RW05'],
            [
                'parent_tenant_id' => $rw->id,
                'type' => 'rt',
                'name' => 'RT 01 / RW 05 Sukamaju (Demo)',
                'kota' => 'Bandung',
                'provinsi' => 'Jawa Barat',
                'status' => 'active',
                'plan_id' => $plan->id,
            ],
        );

        $ketua = User::query()->firstOrCreate(
            ['email' => 'ketua@rtpro.demo'],
            [
                'tenant_id' => $rt->id,
                'name' => 'Pak Andri (Ketua RT)',
                'password' => 'Demo1234!',
                'status' => 'active',
            ],
        );
        $ketua->assignRole('ketua_rt');

        $bendahara = User::query()->firstOrCreate(
            ['email' => 'bendahara@rtpro.demo'],
            [
                'tenant_id' => $rt->id,
                'name' => 'Ibu Rina (Bendahara)',
                'password' => 'Demo1234!',
                'status' => 'active',
            ],
        );
        $bendahara->assignRole('bendahara');

        $warga = User::query()->firstOrCreate(
            ['email' => 'warga@rtpro.demo'],
            [
                'tenant_id' => $rt->id,
                'name' => 'Budi Santoso (Warga)',
                'password' => 'Demo1234!',
                'status' => 'active',
            ],
        );
        $warga->assignRole('warga');

        $kk = Household::query()->firstOrCreate(
            ['tenant_id' => $rt->id, 'kk_hash' => Household::hashKk('3273010101900001')],
            [
                'kk_number_enc' => '3273010101900001',
                'address' => 'Jl. Merdeka No. 10',
                'rt' => '01',
                'rw' => '05',
            ],
        );

        Resident::query()->firstOrCreate(
            ['tenant_id' => $rt->id, 'nik_hash' => Resident::hashNik('3273010101900001')],
            [
                'household_id' => $kk->id,
                'nik_enc' => '3273010101900001',
                'name' => 'Budi Santoso',
                'gender' => 'L',
                'residence_status' => 'tetap',
            ],
        );

        FeeType::query()->firstOrCreate(
            ['tenant_id' => $rt->id, 'name' => 'Iuran Kebersihan & Keamanan'],
            ['amount' => 50000, 'basis' => 'kk', 'period' => 'monthly', 'is_active' => true],
        );

        CashAccount::query()->firstOrCreate(
            ['tenant_id' => $rt->id, 'name' => 'Kas Utama RT 01'],
            ['balance' => 0],
        );
    }
}
