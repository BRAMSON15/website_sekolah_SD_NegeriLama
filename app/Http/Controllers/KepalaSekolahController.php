<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use App\Services\KepalaSekolahService;
use App\Services\WebsiteContentService;

class KepalaSekolahController extends Controller
{
    public function __construct(
        protected KepalaSekolahService $kepalaSekolahService,
        protected WebsiteContentService $websiteService
    ) {}

    /**
     * Dashboard Utama Monitoring Kepala Sekolah (Ringkasan Eksekutif)
     */
    public function dashboard()
    {
        $settings = $this->websiteService->getSettings();
        $user = Auth::user();
        $dashboardData = $this->kepalaSekolahService->getDashboardData($user);

        return view('kepsek.dashboard', array_merge(['settings' => $settings], $dashboardData));
    }

    /**
     * Profil akun Kepala Sekolah.
     */
    public function profile()
    {
        $settings = $this->websiteService->getSettings();

        return view('kepsek.profile', [
            'settings' => $settings,
            'user' => Auth::user(),
        ]);
    }

    /**
     * Perbarui profil akun Kepala Sekolah.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:users,nip,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'current_password:web'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        if ($request->filled('password') && ! $request->filled('current_password')) {
            return back()
                ->withErrors(['current_password' => 'Masukkan kata sandi saat ini untuk mengubah kata sandi.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated, $user): void {
            $user->name = $validated['name'];
            $user->nip = $validated['nip'] ?: null;
            $user->email = $validated['email'];

            if ($request->filled('password')) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            if (in_array($user->role, ['kepala_sekolah', 'kepsek'], true)) {
                $this->websiteService->saveSettings([
                    'principal_name' => $validated['name'],
                ]);
            }
        });

        return redirect()
            ->route('kepsek.profile')
            ->with('success', 'Profil akun Kepala Sekolah berhasil diperbarui.');
    }

    /**
     * Monitoring Data Guru & Keaktifan Pengajaran
     */
    public function monitoringGuru(Request $request)
    {
        $settings = $this->websiteService->getSettings();
        $guruData = $this->kepalaSekolahService->getMonitoringGuruData($request);

        return view('kepsek.guru', array_merge(['settings' => $settings], $guruData));
    }

    /**
     * Monitoring Media Pembelajaran (Video & Modul Materi)
     */
    public function monitoringPembelajaran(Request $request)
    {
        $settings = $this->websiteService->getSettings();
        $pembelajaranData = $this->kepalaSekolahService->getMonitoringPembelajaranData($request);

        return view('kepsek.pembelajaran', array_merge(['settings' => $settings], $pembelajaranData));
    }

    /**
     * Monitoring PPDB Online (Penerimaan Peserta Didik Baru)
     */
    public function monitoringPpdb(Request $request)
    {
        $settings = $this->websiteService->getSettings();
        $ppdbData = $this->kepalaSekolahService->getMonitoringPpdbData($request);

        if (!empty($ppdbData['isPrint'])) {
            return view('kepsek.ppdb-print', array_merge(['settings' => $settings], $ppdbData));
        }

        return view('kepsek.ppdb', array_merge(['settings' => $settings], $ppdbData));
    }

    /**
     * Monitoring Status Sistem & Informasi Sekolah
     */
    public function monitoringSistem()
    {
        $settings = $this->websiteService->getSettings();
        $sistemData = $this->kepalaSekolahService->getMonitoringSistemData();

        return view('kepsek.sistem', array_merge(['settings' => $settings], $sistemData));
    }
}
