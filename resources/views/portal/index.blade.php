@extends('layouts.app')

@section('title', 'Portal Dokumen Kantor — Enterprise WFH Hub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800">
                Paket B — Dokumen Perkantoran • WFH Cloud & Tailscale
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-900">Enterprise Document & Collaboration Hub</h1>
            <p class="text-sm text-slate-600">Portal Informasi Internal Kantor & Integrasi Nextcloud untuk Sistem Kerja Hibrida (WFH)</p>
        </div>
        <div class="flex flex-col sm:items-end gap-2">
            <a href="{{ $nextcloudUrl }}" target="_blank" rel="noopener"
               class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm">
                Buka Nextcloud Kantor &rarr;
            </a>
            <span class="text-xs text-slate-500">Nextcloud: <code class="font-mono">{{ $nextcloudUrl }}</code> • Host: <code class="font-mono">{{ $hostname }}</code></span>
        </div>
    </header>

    @if (session('success'))
        <div class="mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Direktori Divisi & Akses Nextcloud -->
    <section class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Divisi HR</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-medium">Kuota 1 GB/staf</span>
            </div>
            <h2 class="mt-2 text-lg font-bold text-slate-900">Folder Bersama SOP HR</h2>
            <p class="mt-1 text-xs text-slate-600">Staf HR dapat mengunggah dan membagikan memo SOP. Staf Keuangan memiliki izin <strong>Read-Only</strong>.</p>
            <a href="{{ $sopHrUrl }}" target="_blank" rel="noopener"
               class="mt-4 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Akses Folder SOP HR &rarr;
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-sky-600">Divisi Keuangan</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-sky-100 text-sky-700 font-medium">Kuota 1 GB/staf</span>
            </div>
            <h2 class="mt-2 text-lg font-bold text-slate-900">Ruang Dokumen Keuangan</h2>
            <p class="mt-1 text-xs text-slate-600">Akses laporan bulanan, arsip tagihan, serta dokumen SOP HR yang dibagikan lintas divisi.</p>
            <a href="{{ $financeUrl }}" target="_blank" rel="noopener"
               class="mt-4 inline-flex items-center text-sm font-semibold text-sky-600 hover:text-sky-800">
                Buka Ruang Keuangan &rarr;
            </a>
        </div>

        <div class="bg-slate-900 text-white rounded-2xl p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wide text-indigo-300">Keamanan WFH</span>
            <h2 class="mt-2 text-lg font-bold">Jaringan Privat Tailscale</h2>
            <p class="mt-1 text-xs text-slate-300">Pastikan perangkat WFH terhubung ke SDN Tailscale dan IP Tailscale server telah terdaftar pada <code class="font-mono text-indigo-200">trusted_domains</code> Nextcloud.</p>
            <a href="{{ route('portal.health') }}" target="_blank"
               class="mt-4 inline-flex items-center text-xs font-semibold text-indigo-300 hover:text-white">
                Cek Status JSON Portal &rarr;
            </a>
        </div>
    </section>

    <section class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daftar Memo Internal -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Memo & Dokumen Internal ({{ $memos->count() }})</h2>
                <p class="text-xs text-slate-500">Daftar pengumuman dan tautan cepat dokumen kolaborasi Nextcloud</p>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($memos as $memo)
                    <article class="p-6 hover:bg-slate-50">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $memo->division === 'HR' ? 'bg-indigo-100 text-indigo-800' : 'bg-sky-100 text-sky-800' }}">
                                Divisi {{ $memo->division }}
                            </span>
                            <span class="text-slate-500">Oleh: {{ $memo->author }}</span>
                            <span class="text-slate-400">•</span>
                            <span class="text-slate-500">{{ $memo->access_policy }}</span>
                        </div>
                        <h3 class="mt-2 text-base font-bold text-slate-900">{{ $memo->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $memo->summary }}</p>
                        @if ($memo->nextcloud_link)
                            <a href="{{ $memo->nextcloud_link }}" target="_blank" rel="noopener"
                               class="mt-3 inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                Buka Dokumen di Nextcloud &rarr;
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>

        <!-- Form Tambah Memo -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 h-fit">
            <h2 class="text-lg font-semibold text-slate-900">Publikasikan Memo Baru</h2>
            <p class="text-xs text-slate-500 mb-4">Tautkan memo yang sudah diunggah ke Nextcloud agar mudah diakses tim WFH.</p>

            <form action="{{ route('memos.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Memo</label>
                    <input type="text" name="title" required placeholder="Contoh: Memo Jadwal WFH Q2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Divisi</label>
                        <select name="division" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="HR">HR</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pengirim</label>
                        <input type="text" name="author" required placeholder="Staf HR"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kebijakan Akses</label>
                    <input type="text" name="access_policy" value="HR (Edit) • Keuangan (Read-Only)" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan</label>
                    <textarea name="summary" rows="3" required placeholder="Isi ringkasan memo..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Link Share Nextcloud (Opsional)</label>
                    <input type="url" name="nextcloud_link" placeholder="http://100.x.y.z:8080/s/..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Simpan Memo
                </button>
            </form>
        </div>
    </section>
</div>
@endsection
