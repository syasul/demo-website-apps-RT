<?php

namespace Database\Seeders;

use App\Domain\Letter\Models\LetterType;
use Illuminate\Database\Seeder;

class LetterTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'DOMISILI', 'name' => 'Surat Keterangan Domisili'],
            ['code' => 'SKTM', 'name' => 'Surat Keterangan Tidak Mampu'],
            ['code' => 'KTP-KK', 'name' => 'Surat Pengantar KTP / KK'],
            ['code' => 'SKCK', 'name' => 'Surat Pengantar SKCK'],
            ['code' => 'PINDAH', 'name' => 'Surat Keterangan Pindah / Datang'],
            ['code' => 'USAHA', 'name' => 'Surat Keterangan Usaha'],
            ['code' => 'KEMATIAN', 'name' => 'Surat Keterangan Kematian'],
            ['code' => 'KELAHIRAN', 'name' => 'Surat Keterangan Kelahiran'],
            ['code' => 'KERAMAIAN', 'name' => 'Surat Izin Keramaian'],
            ['code' => 'BAST', 'name' => 'Berita Acara Serah Terima Pengurus RT'],
            ['code' => 'UMUM', 'name' => 'Surat Pengantar Umum'],
        ];

        foreach ($types as $type) {
            LetterType::query()->firstOrCreate(
                ['tenant_id' => null, 'code' => $type['code']],
                ['name' => $type['name'], 'requires_approval' => true, 'is_active' => true],
            );
        }
    }
}
