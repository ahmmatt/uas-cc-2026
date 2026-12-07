<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Patient::count() > 0) {
            return;
        }

        Patient::create([
            'medical_record_number' => 'RM-2026-0001',
            'full_name' => 'Budi Santoso',
            'birth_date' => '1992-05-14',
            'department' => 'Poli Umum',
            'notes' => 'Pasien contoh untuk pengujian rekam medis & hasil laboratorium.',
        ]);

        Patient::create([
            'medical_record_number' => 'RM-2026-0002',
            'full_name' => 'Siti Rahmawati',
            'birth_date' => '1988-11-22',
            'department' => 'Radiologi',
            'notes' => 'Pemeriksaan rontgen toraks berkala.',
        ]);
    }
}
