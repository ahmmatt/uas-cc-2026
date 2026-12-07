<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ClinicController extends Controller
{
    public function index(): View
    {
        $patients = Patient::with('medicalRecords')->latest()->get();
        $records = MedicalRecord::with('patient')->latest()->get();

        $storageStatus = $this->checkStorageHealth();

        return view('clinic.index', [
            'patients' => $patients,
            'records' => $records,
            'storageStatus' => $storageStatus,
            'bucket' => config('filesystems.disks.s3.bucket'),
            'endpoint' => config('filesystems.disks.s3.endpoint'),
            'hostname' => gethostname() ?: 'unknown',
        ]);
    }

    public function storePatient(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'birth_date' => ['required', 'date'],
            'department' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $rmNumber = 'RM-' . now()->format('Y') . '-' . str_pad((string) (Patient::max('id') + 1), 4, '0', STR_PAD_LEFT);

        Patient::create([
            'medical_record_number' => $rmNumber,
            ...$validated,
        ]);

        return redirect()->route('clinic.index')->with('success', "Data pasien {$validated['full_name']} ({$rmNumber}) berhasil ditambahkan.");
    }

    public function uploadRecord(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:20480'],
        ]);

        $file = $request->file('file');
        $patient = Patient::findOrFail($validated['patient_id']);
        $safeName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $ext = $file->getClientOriginalExtension();
        $objectKey = sprintf(
            'patients/%s/%s-%s.%s',
            $patient->medical_record_number,
            now()->format('YmdHis'),
            $safeName ?: 'berkas',
            $ext
        );

        try {
            Storage::disk('s3')->put($objectKey, file_get_contents($file->getRealPath()));
        } catch (Throwable $e) {
            return redirect()
                ->route('clinic.index')
                ->with('error', 'Gagal mengunggah berkas ke Cloud Object Storage: ' . $e->getMessage());
        }

        MedicalRecord::create([
            'patient_id' => $patient->id,
            'category' => $validated['category'],
            'original_name' => $file->getClientOriginalName(),
            'object_key' => $objectKey,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('clinic.index')->with('success', "Berkas '{$file->getClientOriginalName()}' tersimpan di bucket " . config('filesystems.disks.s3.bucket') . '.');
    }

    public function downloadRecord(MedicalRecord $record): StreamedResponse|RedirectResponse
    {
        try {
            if (! Storage::disk('s3')->exists($record->object_key)) {
                return redirect()->route('clinic.index')->with('error', 'Berkas tidak ditemukan di Object Storage.');
            }

            return Storage::disk('s3')->download($record->object_key, $record->original_name);
        } catch (Throwable $e) {
            return redirect()->route('clinic.index')->with('error', 'Gagal mengunduh berkas dari Object Storage: ' . $e->getMessage());
        }
    }

    public function health()
    {
        $storage = $this->checkStorageHealth();

        return response()->json([
            'service' => 'paket-a-klinik',
            'status' => 'ok',
            'hostname' => gethostname(),
            'storage' => $storage,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    private function checkStorageHealth(): array
    {
        try {
            Storage::disk('s3')->files('/');

            return [
                'connected' => true,
                'message' => 'Terhubung ke bucket ' . config('filesystems.disks.s3.bucket'),
            ];
        } catch (Throwable $e) {
            return [
                'connected' => false,
                'message' => 'Belum terhubung (' . Str::limit($e->getMessage(), 120) . ')',
            ];
        }
    }
}
