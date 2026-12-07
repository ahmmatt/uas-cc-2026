<?php

namespace App\Http\Controllers;

use App\Models\Memo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(): View
    {
        return view('portal.index', [
            'memos' => Memo::latest()->get(),
            'nextcloudUrl' => config('services.nextcloud.url'),
            'sopHrUrl' => config('services.nextcloud.sop_hr_url'),
            'financeUrl' => config('services.nextcloud.finance_url'),
            'hostname' => gethostname() ?: 'doc-hub-server',
        ]);
    }

    public function storeMemo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'division' => ['required', 'in:HR,Keuangan,Umum'],
            'author' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:600'],
            'nextcloud_link' => ['nullable', 'url', 'max:500'],
            'access_policy' => ['required', 'string', 'max:120'],
        ]);

        Memo::create($validated);

        return redirect()->route('portal.index')->with('success', 'Memo internal berhasil dipublikasikan ke Portal Dokumen Kantor.');
    }

    public function health()
    {
        return response()->json([
            'service' => 'paket-b-dokumen-kantor',
            'status' => 'ok',
            'hostname' => gethostname(),
            'nextcloud_url' => config('services.nextcloud.url'),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
