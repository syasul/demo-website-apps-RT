<?php

namespace Database\Seeders;

use App\Domain\Announcement\Models\Announcement;
use App\Domain\Complaint\Models\Complaint;
use App\Domain\Event\Models\Event;
use App\Domain\Finance\Models\CashAccount;
use App\Domain\Finance\Models\CashTransaction;
use App\Domain\Finance\Models\FeeType;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Finance\Models\Payment;
use App\Domain\Guest\Models\Guest;
use App\Domain\Letter\Models\LetterRequest;
use App\Domain\Letter\Models\LetterType;
use App\Domain\Patrol\Models\PatrolSchedule;
use App\Domain\Resident\Models\Household;
use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Plan;
use App\Domain\Tenant\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            LetterTypeSeeder::class,
        ]);

        Plan::query()->firstOrCreate(
            ['code' => 'starter'],
            [
                'name' => 'Starter RT',
                'price_monthly' => 49000,
                'price_yearly' => 490000,
                'limits' => ['max_residents' => 100, 'wa_credits' => 50],
                'is_active' => true,
            ],
        );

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
                'name' => 'RW 05 Kelurahan Sukamaju',
                'address' => 'Jl. Sukamaju Raya No. 1',
                'kelurahan' => 'Sukamaju',
                'kecamatan' => 'Cibeunying Kidul',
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
                'name' => 'RT 01 / RW 05 Sukamaju',
                'address' => 'Jl. Merdeka Blok A–C, Sukamaju',
                'kelurahan' => 'Sukamaju',
                'kecamatan' => 'Cibeunying Kidul',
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
                'phone' => '081234567801',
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
                'phone' => '081234567802',
                'password' => 'Demo1234!',
                'status' => 'active',
            ],
        );
        $bendahara->assignRole('bendahara');

        $warga = User::query()->firstOrCreate(
            ['email' => 'warga@rtpro.demo'],
            [
                'tenant_id' => $rt->id,
                'name' => 'Budi Santoso',
                'phone' => '081234567803',
                'password' => 'Demo1234!',
                'status' => 'active',
            ],
        );
        $warga->assignRole('warga');

        $satpam = User::query()->firstOrCreate(
            ['email' => 'keamanan@rtpro.demo'],
            [
                'tenant_id' => $rt->id,
                'name' => 'Pak Dedi (Keamanan)',
                'phone' => '081234567804',
                'password' => 'Demo1234!',
                'status' => 'active',
            ],
        );
        $satpam->assignRole('petugas_keamanan');

        // Seed 10 realistic households & 15 residents
        $residentSamples = [
            ['3273010101900001', 'Budi Santoso', 'L', 'tetap', 'Karyawan Swasta', 'Jl. Merdeka Blok A No. 10'],
            ['3273010202920002', 'Siti Nurhaliza', 'P', 'tetap', 'Ibu Rumah Tangga', 'Jl. Merdeka Blok A No. 10'],
            ['3273010303850003', 'Hendra Wijaya', 'L', 'tetap', 'Wiraswasta', 'Jl. Merdeka Blok A No. 12'],
            ['3273010404880004', 'Dewi Lestari', 'P', 'tetap', 'Guru', 'Jl. Merdeka Blok A No. 14'],
            ['3273010505800005', 'Agus Pratama', 'L', 'tetap', 'PNS', 'Jl. Merdeka Blok B No. 01'],
            ['3273010606950006', 'Rizky Ramadhan', 'L', 'kontrak', 'Software Engineer', 'Jl. Merdeka Blok B No. 03'],
            ['3273010707930007', 'Putri Maharani', 'P', 'kontrak', 'Desainer Grafis', 'Jl. Merdeka Blok B No. 05'],
            ['3273010808780008', 'Slamet Riyadi', 'L', 'tetap', 'Pedagang', 'Jl. Merdeka Blok B No. 07'],
            ['3273010909820009', 'Yuni Kartika', 'P', 'tetap', 'Perawat', 'Jl. Merdeka Blok C No. 02'],
            ['3273011010980010', 'Fajar Nugroho', 'L', 'kos', 'Mahasiswa', 'Jl. Merdeka Blok C No. 04'],
            ['3273011111910011', 'Nadia Kusuma', 'P', 'tetap', 'Akuntan', 'Jl. Merdeka Blok C No. 06'],
            ['3273011212860012', 'Darmawan Saputra', 'L', 'tetap', 'Teknisi', 'Jl. Merdeka Blok C No. 08'],
        ];

        $households = [];
        $residents = [];

        foreach ($residentSamples as $idx => [$nik, $name, $gender, $status, $job, $addr]) {
            $kkNum = '327301990000'.str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);
            $kk = Household::query()->firstOrCreate(
                ['tenant_id' => $rt->id, 'kk_hash' => Household::hashKk($kkNum)],
                [
                    'kk_number_enc' => $kkNum,
                    'address' => $addr,
                    'rt' => '01',
                    'rw' => '05',
                    'status' => 'active',
                ],
            );
            $households[] = $kk;

            $residents[] = Resident::query()->firstOrCreate(
                ['tenant_id' => $rt->id, 'nik_hash' => Resident::hashNik($nik)],
                [
                    'household_id' => $kk->id,
                    'nik_enc' => $nik,
                    'name' => $name,
                    'gender' => $gender,
                    'occupation' => $job,
                    'residence_status' => $status,
                    'is_active' => true,
                ],
            );
        }

        // Seed Letters (various statuses)
        if (LetterRequest::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            $domisili = LetterType::query()->where('code', 'DOMISILI')->first();
            $skck = LetterType::query()->where('code', 'SKCK')->first();
            $usaha = LetterType::query()->where('code', 'USAHA')->first();
            $ktp = LetterType::query()->where('code', 'KTP-KK')->first();

            $letterSamples = [
                [$domisili, $residents[0], 'issued', '001/DOMISILI/RT01-RW05/XII/2026', 'Pendaftaran sekolah anak'],
                [$skck, $residents[5], 'issued', '002/SKCK/RT01-RW05/XII/2026', 'Melamar pekerjaan'],
                [$usaha, $residents[2], 'submitted', null, 'Pengajuan KUR UMKM'],
                [$ktp, $residents[9], 'verified', null, 'Perpanjangan KTP elektronik'],
                [$domisili, $residents[6], 'submitted', null, 'Pembukaan rekening bank'],
            ];

            foreach ($letterSamples as [$type, $res, $st, $num, $purpose]) {
                if ($type === null) {
                    continue;
                }
                LetterRequest::query()->create([
                    'tenant_id' => $rt->id,
                    'type_id' => $type->id,
                    'resident_id' => $res->id,
                    'requested_by' => $warga->id,
                    'number' => $num,
                    'status' => $st,
                    'data' => ['keperluan' => $purpose],
                    'verify_token' => $st === 'issued' ? hash('sha256', (string) Str::uuid7().$res->id) : null,
                    'signed_by' => $st === 'issued' ? $ketua->id : null,
                    'issued_at' => $st === 'issued' ? now()->subDays(2) : null,
                ]);
            }
        }

        // Seed Finance (FeeType, CashAccount, Invoices, Payments, CashTransactions)
        $feeType = FeeType::query()->firstOrCreate(
            ['tenant_id' => $rt->id, 'name' => 'Iuran Kebersihan & Keamanan'],
            ['amount' => 50000, 'basis' => 'kk', 'period' => 'monthly', 'is_active' => true],
        );

        $account = CashAccount::query()->firstOrCreate(
            ['tenant_id' => $rt->id, 'name' => 'Kas Utama RT 01'],
            ['balance' => 14850000],
        );

        $period = now('Asia/Jakarta')->format('Y-m');
        foreach ($households as $idx => $kk) {
            $isPaid = $idx < 8;
            $inv = Invoice::query()->withoutGlobalScope('tenant')->firstOrCreate(
                [
                    'tenant_id' => $rt->id,
                    'household_id' => $kk->id,
                    'fee_type_id' => $feeType->id,
                    'period' => $period,
                ],
                [
                    'amount' => 50000,
                    'due_date' => now('Asia/Jakarta')->endOfMonth()->toDateString(),
                    'status' => $isPaid ? 'paid' : 'unpaid',
                    'paid_at' => $isPaid ? now()->subDays(rand(1, 5)) : null,
                ],
            );

            if ($isPaid && Payment::query()->withoutGlobalScope('tenant')->where('invoice_id', $inv->id)->doesntExist()) {
                Payment::query()->create([
                    'tenant_id' => $rt->id,
                    'invoice_id' => $inv->id,
                    'method' => $idx % 2 === 0 ? 'qris' : 'cash',
                    'amount' => 50000,
                    'status' => 'paid',
                    'recorded_by' => $bendahara->id,
                ]);
            }
        }

        if (CashTransaction::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            $txSamples = [
                [5, 'income', 'Iuran Bulanan', 3800000, 'Rekap iuran warga bulan lalu -5'],
                [5, 'expense', 'Kebersihan', 1450000, 'Honor petugas sampah & perawatan taman'],
                [4, 'income', 'Iuran Bulanan', 4100000, 'Rekap iuran warga bulan lalu -4'],
                [4, 'expense', 'Keamanan', 1800000, 'Honor satpam & perlengkapan pos ronda'],
                [3, 'income', 'Iuran Bulanan', 3950000, 'Rekap iuran warga bulan lalu -3'],
                [3, 'expense', 'Infrastruktur', 2100000, 'Perbaikan lampu jalan Blok B'],
                [2, 'income', 'Iuran Bulanan', 4250000, 'Rekap iuran warga bulan lalu -2'],
                [2, 'expense', 'Sosial', 950000, 'Santunan & konsumsi kerja bakti'],
                [1, 'income', 'Iuran Bulanan', 4400000, 'Rekap iuran warga bulan lalu'],
                [1, 'expense', 'Operasional', 1350000, 'Listrik pos keamanan & ATK RT'],
                [0, 'income', 'Iuran Bulanan', 4600000, 'Penerimaan iuran bulan berjalan'],
                [0, 'expense', 'Kebersihan', 1200000, 'Pengangkutan sampah & fogging'],
            ];

            foreach ($txSamples as [$monthsAgo, $type, $cat, $amt, $desc]) {
                CashTransaction::query()->create([
                    'tenant_id' => $rt->id,
                    'account_id' => $account->id,
                    'type' => $type,
                    'category' => $cat,
                    'amount' => $amt,
                    'transaction_date' => now('Asia/Jakarta')->subMonths($monthsAgo)->startOfMonth()->addDays(5)->toDateString(),
                    'description' => $desc,
                    'created_by' => $bendahara->id,
                ]);
            }
        }

        // Seed Announcements, Events, Complaints, Guests, Patrols
        if (Announcement::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            Announcement::query()->create([
                'tenant_id' => $rt->id,
                'title' => 'Kerja Bakti & Fogging Lingkungan Minggu Ini',
                'body' => 'Diharapkan kehadiran seluruh warga RT 01 pada hari Minggu pukul 07.00 WIB di halaman Balai RT untuk kerja bakti pembersihan saluran air dan fogging.',
                'is_pinned' => true,
                'published_at' => now()->subDay(),
                'created_by' => $ketua->id,
            ]);
            Announcement::query()->create([
                'tenant_id' => $rt->id,
                'title' => 'Pembayaran Iuran Bulan Ini Sudah Bisa via QRIS',
                'body' => 'Warga kini dapat membayar iuran kebersihan & keamanan melalui QRIS atau aplikasi mobile RT Pro. Bukti pembayaran tercatat otomatis.',
                'is_pinned' => false,
                'published_at' => now()->subDays(3),
                'created_by' => $bendahara->id,
            ]);
        }

        if (Event::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            Event::query()->create([
                'tenant_id' => $rt->id,
                'title' => 'Kerja Bakti Lingkungan RT 01',
                'description' => 'Pembersihan drainase Blok A–C.',
                'location' => 'Balai RT 01',
                'starts_at' => now('Asia/Jakarta')->addDays(3)->setTime(7, 0),
                'created_by' => $ketua->id,
            ]);
            Event::query()->create([
                'tenant_id' => $rt->id,
                'title' => 'Rapat Koordinasi Pengurus & Warga',
                'description' => 'Pembahasan laporan kas triwulan & jadwal ronda.',
                'location' => 'Balai RT 01',
                'starts_at' => now('Asia/Jakarta')->addDays(7)->setTime(19, 30),
                'created_by' => $ketua->id,
            ]);
        }

        if (Complaint::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            $complaints = [
                ['infrastruktur', 'Lampu PJU Blok B No. 4 padam', 'Lampu jalan sudah 2 malam mati, mohon segera diganti.', 'high', 'open'],
                ['kebersihan', 'Saluran air depan Blok A mampet', 'Saat hujan deras air meluap ke jalan.', 'medium', 'in_progress'],
                ['keamanan', 'Portal gang timur perlu pelumas', 'Engsel portal agak macet saat ditutup malam.', 'low', 'resolved'],
            ];
            foreach ($complaints as [$cat, $title, $desc, $prio, $st]) {
                Complaint::query()->create([
                    'tenant_id' => $rt->id,
                    'reported_by' => $warga->id,
                    'category' => $cat,
                    'title' => $title,
                    'description' => $desc,
                    'priority' => $prio,
                    'status' => $st,
                ]);
            }
        }

        if (Guest::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            $guestSamples = [
                ['Rudi Hartono (Keluarga)', '081322445566', 'Menginap kunjungan keluarga 3 hari', 'Jl. Merdeka Blok A No. 10', 6, 2, null],
                ['Ahmad Fauzi', '081299887766', 'Tamu dinas luar kota', 'Jl. Merdeka Blok B No. 03', 18, 1, null],
                ['Sari Wulandari', '085711223344', 'Kerabat menghadiri hajatan', 'Jl. Merdeka Blok C No. 06', 3, 3, null],
                ['Bambang Pamungkas', '081988776655', 'Teknisi renovasi rumah', 'Jl. Merdeka Blok A No. 14', 48, 0, now()->subHours(4)],
            ];

            foreach ($guestSamples as [$gName, $gPhone, $gPurpose, $gHost, $hoursAgo, $daysLeave, $leftAt]) {
                Guest::query()->create([
                    'tenant_id' => $rt->id,
                    'reported_by' => $warga->id,
                    'name' => $gName,
                    'phone' => $gPhone,
                    'purpose' => $gPurpose,
                    'host_address' => $gHost,
                    'arrived_at' => now()->subHours($hoursAgo),
                    'expected_leave_at' => $daysLeave > 0 ? now()->addDays($daysLeave) : null,
                    'left_at' => $leftAt,
                    'qr_token' => hash('sha256', (string) Str::uuid7().$gName),
                ]);
            }
        }

        if (PatrolSchedule::query()->withoutGlobalScope('tenant')->where('tenant_id', $rt->id)->count() === 0) {
            $patrolSamples = [
                [-2, 'Malam (22:00 - 04:00)', $satpam->id, 'completed', 'Pos Utama Blok A — Situasi aman terkendali'],
                [-1, 'Malam (22:00 - 04:00)', $warga->id, 'completed', 'Pos Timur Blok C — Patroli 2 putaran'],
                [0, 'Malam (22:00 - 04:00)', $satpam->id, 'scheduled', 'Pos Utama Blok A'],
                [1, 'Malam (22:00 - 04:00)', $warga->id, 'scheduled', 'Pos Barat Blok B'],
                [2, 'Sore (16:00 - 22:00)', $satpam->id, 'scheduled', 'Pos Utama & Portal Masuk'],
            ];

            foreach ($patrolSamples as [$dayOffset, $shift, $uid, $st, $notes]) {
                PatrolSchedule::query()->create([
                    'tenant_id' => $rt->id,
                    'patrol_date' => now('Asia/Jakarta')->addDays($dayOffset)->toDateString(),
                    'shift' => $shift,
                    'assigned_user_id' => $uid,
                    'status' => $st,
                    'notes' => $notes,
                ]);
            }
        }
    }
}
