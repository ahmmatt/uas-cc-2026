@extends('layouts.app')

@section('title', 'POS Kasir Retail High-Availability')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-900">
                Paket C — POS Kasir • Docker Swarm HA & RustFS S3
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-900">POS Kasir Retail High-Availability</h1>
            <p class="text-sm text-slate-600">Transaksi Kasir Multi-Replica dengan Arsip Struk Otomatis ke Cloud Object Storage</p>
        </div>
        <div class="flex flex-col sm:items-end gap-1 text-xs">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900 text-white font-mono">
                Replica ID: {{ $hostname }}
            </span>
            <span class="text-slate-500">Bucket Arsip: <code class="font-mono">{{ $bucket }}</code> • Endpoint: <code class="font-mono">{{ $endpoint }}</code></span>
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

    <section class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Katalog & Form Transaksi -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-semibold text-slate-900">Katalog Produk & Transaksi Kasir</h2>
            <p class="text-xs text-slate-500 mb-4">Masukkan jumlah item lalu klik proses untuk menyimpan transaksi dan mengarsipkan struk digital ke bucket <code class="font-mono">{{ $bucket }}</code>.</p>

            <form action="{{ route('pos.checkout') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kasir</label>
                    <input type="text" name="cashier_name" value="Kasir Promo 01" required
                        class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($products as $product)
                        <div class="rounded-xl border border-slate-200 p-4 flex items-center justify-between gap-3 hover:border-amber-300">
                            <div>
                                <span class="text-xs font-mono text-slate-400">{{ $product->sku }} • {{ $product->category }}</span>
                                <h3 class="font-semibold text-slate-900 text-sm">{{ $product->name }}</h3>
                                <p class="text-sm font-bold text-amber-700">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex flex-col items-end">
                                <label class="text-[11px] text-slate-500 mb-1">Qty</label>
                                <input type="number" name="quantities[{{ $product->id }}]" min="0" max="99" value="0"
                                    class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-center font-semibold">
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold shadow-sm cursor-pointer">
                    Simpan Transaksi & Arsipkan Struk ke S3
                </button>
            </form>
        </div>

        <!-- Info Stress Test & Endpoint -->
        <div class="bg-slate-900 text-white rounded-2xl p-6 h-fit space-y-4">
            <h2 class="text-lg font-bold">Endpoint Uji Beban & Swarm</h2>
            <p class="text-xs text-slate-300">Gunakan endpoint berikut untuk pengujian Stress Test (<code class="font-mono text-amber-300">ab</code>, <code class="font-mono text-amber-300">wrk</code>, <code class="font-mono text-amber-300">k6</code>, atau <code class="font-mono text-amber-300">Locust</code>) pada 3 vs 5 replica:</p>
            <div class="space-y-2 text-xs font-mono">
                <div class="p-2.5 rounded-lg bg-slate-800">GET /</div>
                <div class="p-2.5 rounded-lg bg-slate-800">GET /api/products</div>
                <div class="p-2.5 rounded-lg bg-slate-800">GET /api/health</div>
            </div>
            <div class="pt-2 border-t border-slate-700 text-xs text-slate-300">
                Setiap respons menyertakan header <code class="font-mono text-amber-300">X-Replica-Host</code> untuk memverifikasi distribusi load balancing Docker Swarm.
            </div>
        </div>
    </section>

    <!-- Riwayat Transaksi & Struk S3 -->
    <section class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-semibold text-slate-900">Riwayat Transaksi & Arsip Struk ({{ $transactions->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">Invoice</th>
                        <th class="px-6 py-3 text-left">Kasir</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Dilayani Replica</th>
                        <th class="px-6 py-3 text-left">Status S3</th>
                        <th class="px-6 py-3 text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $trx)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-900">{{ $trx->invoice_number }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $trx->cashier_name }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $trx->served_by_replica }}</td>
                            <td class="px-6 py-4">
                                @if ($trx->archived_to_s3)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Tersimpan di S3</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">Gagal Arsip</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($trx->archived_to_s3)
                                    <a href="{{ route('pos.receipt', $trx) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                        Unduh Struk
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada transaksi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
