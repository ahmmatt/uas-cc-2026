<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PosController extends Controller
{
    public function index(): Response
    {
        $hostname = gethostname() ?: 'pos-replica';

        return response()
            ->view('pos.index', [
                'products' => Product::orderBy('name')->get(),
                'transactions' => Transaction::latest()->take(20)->get(),
                'hostname' => $hostname,
                'bucket' => config('filesystems.disks.s3.bucket'),
                'endpoint' => config('filesystems.disks.s3.endpoint'),
            ])
            ->header('X-Replica-Host', $hostname);
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cashier_name' => ['required', 'string', 'max:100'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $items = [];
        $total = 0;

        foreach ($validated['quantities'] as $productId => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                continue;
            }
            $product = Product::find($productId);
            if (! $product) {
                continue;
            }
            $subtotal = $product->price * $qty;
            $items[] = [
                'sku' => $product->sku,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }

        if (empty($items)) {
            return redirect()->route('pos.index')->with('error', 'Pilih minimal 1 item produk untuk diproses.');
        }

        $replica = gethostname() ?: 'pos-replica';
        $invoiceNumber = 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
        $receiptKey = sprintf('struk/%s/%s.txt', now()->format('Y-m-d'), $invoiceNumber);

        $receiptLines = [
            '========================================',
            '       POS KASIR RETAIL HIGH-AVAIL      ',
            '========================================',
            "No. Struk : {$invoiceNumber}",
            'Tanggal   : ' . now()->format('d-m-Y H:i:s'),
            "Kasir     : {$validated['cashier_name']}",
            "Replica   : {$replica}",
            '----------------------------------------',
        ];
        foreach ($items as $item) {
            $receiptLines[] = sprintf('%s x%d  Rp %s', $item['name'], $item['qty'], number_format($item['subtotal'], 0, ',', '.'));
        }
        $receiptLines[] = '----------------------------------------';
        $receiptLines[] = 'TOTAL     : Rp ' . number_format($total, 0, ',', '.');
        $receiptLines[] = '========================================';

        $archived = false;
        $s3Error = null;
        try {
            Storage::disk('s3')->put($receiptKey, implode("\n", $receiptLines));
            $archived = true;
        } catch (Throwable $e) {
            $s3Error = $e->getMessage();
        }

        Transaction::create([
            'invoice_number' => $invoiceNumber,
            'cashier_name' => $validated['cashier_name'],
            'items' => $items,
            'total_amount' => $total,
            'served_by_replica' => $replica,
            'receipt_object_key' => $archived ? $receiptKey : null,
            'archived_to_s3' => $archived,
        ]);

        if (! $archived) {
            return redirect()
                ->route('pos.index')
                ->with('error', "Transaksi {$invoiceNumber} tersimpan di DB, tetapi gagal arsip struk ke bucket " . config('filesystems.disks.s3.bucket') . ": {$s3Error}");
        }

        return redirect()
            ->route('pos.index')
            ->with('success', "Transaksi {$invoiceNumber} berhasil! Struk diarsipkan ke S3 ({$receiptKey}) oleh replica {$replica}.");
    }

    public function downloadReceipt(Transaction $transaction): StreamedResponse|RedirectResponse
    {
        if (! $transaction->receipt_object_key) {
            return redirect()->route('pos.index')->with('error', 'Arsip struk belum tersedia di Object Storage.');
        }

        try {
            return Storage::disk('s3')->download($transaction->receipt_object_key, $transaction->invoice_number . '.txt');
        } catch (Throwable $e) {
            return redirect()->route('pos.index')->with('error', 'Gagal mengunduh struk dari S3: ' . $e->getMessage());
        }
    }

    public function productsApi(): JsonResponse
    {
        $hostname = gethostname() ?: 'pos-replica';

        return response()
            ->json([
                'service' => 'paket-c-pos-kasir',
                'replica' => $hostname,
                'count' => Product::count(),
                'products' => Product::orderBy('name')->get(['id', 'sku', 'name', 'category', 'price', 'stock']),
            ])
            ->header('X-Replica-Host', $hostname);
    }

    public function health(): JsonResponse
    {
        $hostname = gethostname() ?: 'pos-replica';

        return response()
            ->json([
                'service' => 'paket-c-pos-kasir',
                'status' => 'ok',
                'replica' => $hostname,
                'bucket' => config('filesystems.disks.s3.bucket'),
                'timestamp' => now()->toIso8601String(),
            ])
            ->header('X-Replica-Host', $hostname);
    }
}
