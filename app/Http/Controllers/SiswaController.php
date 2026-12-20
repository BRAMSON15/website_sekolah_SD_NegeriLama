<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Services\SiswaService;
use App\Services\WebsiteContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class SiswaController extends Controller
{
    public function __construct(
        protected SiswaService $siswaService,
        protected WebsiteContentService $websiteService
    ) {}

    /**
     * Beranda khusus siswa terdaftar (Portal Pembelajaran Digital)
     */
    public function beranda(Request $request)
    {
        $settings = $this->websiteService->getSettings();
        $user = Auth::user();
        $berandaData = $this->siswaService->getBerandaData($request, $user);

        return view('siswa.beranda', array_merge(['settings' => $settings], $berandaData));
    }

    /**
     * Download file materi pembelajaran khusus siswa
     */
    public function downloadMateri(LearningMaterial $material)
    {
        return $this->siswaService->downloadMaterial($material);
    }

    /**
     * Verifikasi & Akses Langsung Siswa dengan NISN Terdaftar
     */
    public function aksesNisn(Request $request)
    {
        $request->validate([
            'nisn' => ['required', 'string'],
        ], [
            'nisn.required' => 'Nomor NISN siswa wajib diisi.',
        ]);

        $key = 'akses-nisn:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 15)) {
            $detik = RateLimiter::availableIn($key);

            return back()->with('error_nisn', "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik.");
        }

        $student = $this->siswaService->authenticateByNisn(trim($request->nisn), $request);

        if (! $student) {
            // Hanya percobaan gagal yang dihitung, tertahan 10 menit
            RateLimiter::hit($key, 600);

            return back()
                ->with('error_nisn', 'Nomor NISN tidak ditemukan atau bukan siswa aktif. Silakan periksa kembali.')
                ->withInput();
        }

        return redirect()->route('siswa.beranda')
            ->with('success', 'Verifikasi berhasil! Selamat datang di Ruang Belajar, ' . $student->name . ' (' . $student->class_name . ')!');
    }
}