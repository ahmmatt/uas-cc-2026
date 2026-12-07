@extends('layouts.app')

@section('title', 'Klinik Sehat Terpadu — Rekam Medis & Object Storage')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                Paket A — Pelayanan Kesehatan • SDN Tailscale & S3
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-900">Klinik Sehat Terpadu</h1>
            <p class="text-sm text-slate-600">Sistem Rekam Medis Ringan dengan Penyimpanan Cloud Object Storage (RustFS / S3)</p>
        </div>
        <div class="flex flex-col sm:items-end gap-1 text-xs">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg font-medium {{ $storageStatus['connected'] ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                <span class="w-2 h-2 rounded-full {{ $storageStatus['connected'] ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                {{ $storageStatus['message'] }}
            </span>
            <span class="text-slate-500">Endpoint: <code class="font-mono">{{ $endpoint }}</code> • Bucket: <code class="font-mono">{{ $bucket }}</code> • Node: <code class="font-mono">{{ $hostname }}</code></span>
        </div>
    </header>

    @if (session('success'))
        <div class="mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Form Tambah Pasien -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-semibold text-slate-900">1. Tambah Data Pasien</h2>
            <p class="text-xs text-slate-500 mb-4">Daftarkan pasien baru sebelum mengunggah berkas laboratorium atau radiologi.</p>

            <form action="{{ route('patients.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap Pasien</label>
                    <input type="text" name="full_name" required placeholder="Contoh: dr. Andi Wijaya"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="birth_date" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Poli / Unit</label>
                        <select name="department" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option>Poli Umum</option>
                            <option>Laboratorium</option>
                            <option>Radiologi</option>
                            <option>Poli Penyakit Dalam</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Klinis</label>
                    <textarea name="notes" rows="2" placeholder="Ringkasan keluhan atau pemeriksaan..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">
                    Simpan Data Pasien
                </button>
            </form>
        </div>

        <!-- Form Unggah Berkas Medis ke S3 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-semibold text-slate-900">2. Unggah Berkas Medis ke Object Storage</h2>
            <p class="text-xs text-slate-500 mb-4">Berkas PDF atau citra radiologi akan diunggah langsung ke bucket <code class="font-mono">{{ $bucket }}</code>.</p>

            <form action="{{ route('records.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Pasien</label>
                    <select name="patient_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->medical_record_number }} — {{ $patient->full_name }} ({{ $patient->department }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Berkas</label>
                        <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option>Hasil Laboratorium</option>
                            <option>Citra Radiologi</option>
                            <option>Resume Medis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">File (PDF / JPG / PNG)</label>
                        <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm bg-slate-50">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan Berkas</label>
                    <input type="text" name="description" placeholder="Contoh: Hasil cek darah lengkap / Rontgen Thorax"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                    Unggah ke Bucket {{ $bucket }}
                </button>
            </form>
        </div>
    </section>

    <!-- Daftar Berkas Tersimpan -->
    <section class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Arsip Berkas Medis ({{ $records->count() }})</h2>
                <p class="text-xs text-slate-500">Objek tersimpan persisten di Cloud Object Storage</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">Pasien</th>
                        <th class="px-6 py-3 text-left">Kategori</th>
                        <th class="px-6 py-3 text-left">Nama Berkas & Object Key</th>
                        <th class="px-6 py-3 text-left">Ukuran</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($records as $record)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $record->patient->full_name }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $record->patient->medical_record_number }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-800">{{ $record->category }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $record->original_name }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $record->object_key }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($record->file_size / 1024, 1) }} KB</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('records.download', $record) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                    Unduh dari S3
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Belum ada berkas medis yang diunggah ke bucket <code class="font-mono">{{ $bucket }}</code>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Daftar Pasien -->
    <section class="mt-6 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-semibold text-slate-900">Daftar Pasien Terdaftar ({{ $patients->count() }})</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($patients as $patient)
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <span class="font-mono text-xs text-emerald-700 font-semibold">{{ $patient->medical_record_number }}</span>
                        <h3 class="font-semibold text-slate-900">{{ $patient->full_name }}</h3>
                        <p class="text-xs text-slate-500">{{ $patient->department }} • Lahir: {{ $patient->birth_date->format('d M Y') }} {{ $patient->notes ? '• ' . $patient->notes : '' }}</p>
                    </div>
                    <span class="text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1 rounded-full">
                        {{ $patient->medicalRecords->count() }} berkas medis
                    </span>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
