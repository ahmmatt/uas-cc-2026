<?php

namespace Database\Seeders;

use App\Models\Memo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Memo::count() > 0) {
            return;
        }

        Memo::create([
            'title' => 'SOP Kebijakan Kerja Hibrida (WFH) 2026',
            'division' => 'HR',
            'author' => 'Staf HR',
            'summary' => 'Panduan akses jaringan privat SDN Tailscale dan penyimpanan dokumen di Nextcloud untuk seluruh karyawan WFH.',
            'nextcloud_link' => config('services.nextcloud.sop_hr_url'),
            'access_policy' => 'HR (Edit) • Keuangan (Read-Only)',
        ]);

        Memo::create([
            'title' => 'Prosedur Reimbursement & Laporan Pengeluaran Bulanan',
            'division' => 'Keuangan',
            'author' => 'Staf Keuangan',
            'summary' => 'Format standar pengajuan klaim operasional divisi yang wajib diunggah ke folder Nextcloud Keuangan.',
            'nextcloud_link' => config('services.nextcloud.finance_url'),
            'access_policy' => 'Internal Divisi Keuangan',
        ]);
    }
}
