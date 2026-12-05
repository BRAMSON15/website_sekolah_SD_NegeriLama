<?php

namespace App\Services;

use App\Services\GuruService;
use App\Models\Announcement;
use App\Models\EducationalVideo;
use App\Models\LearningMaterial;
use App\Models\PpdbRegistration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class KepalaSekolahService
{
    public function __construct(
        protected GuruService $guruService
    ) {}
    /**
     * Mengambil seluruh data agregasi dan metrik untuk Dashboard Eksekutif Kepala Sekolah.
     */
    public function getDashboardData($user): array
    {
        // 1. Metrik Utama Sekolah
        $totalGuru = User::where('role', 'guru')->count();
        $totalSiswa = Student::count();
        $totalVideo = EducationalVideo::count();
        $totalMateri = LearningMaterial::count();
        // Hitung semua status PPDB dalam satu query aggregate
        $ppdbCounts = PpdbRegistration::query()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('pending','menunggu') THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status IN ('accepted','diterima') THEN 1 ELSE 0 END) as diterima
            ")
            ->first();

        $totalPpdb         = (int) $ppdbCounts->total;
        $totalPpdbPending  = (int) $ppdbCounts->pending;
        $totalPpdbDiterima = (int) $ppdbCounts->diterima;

        // 2. Performa Guru Pengajar (Keaktifan Konten Digital)
        $teachers = User::where('role', 'guru')
            ->withCount(['materials', 'videos'])
            ->get();

        // 3. Aktivitas Terkini
        $recentVideos = EducationalVideo::with('user')->latest()->take(4)->get();
        $recentMaterials = LearningMaterial::with('user')->latest()->take(4)->get();
        $recentPpdb = PpdbRegistration::latest()->take(5)->get();
        $announcements = Announcement::active()->latest('published_at')->take(4)->get();

        return compact(
            'user',
            'totalGuru',
            'totalSiswa',
            'totalVideo',
            'totalMateri',
            'totalPpdb',
            'totalPpdbPending',
            'totalPpdbDiterima',
            'teachers',
            'recentVideos',
            'recentMaterials',
            'recentPpdb',
            'announcements'
        );
    }

    /**
     * Mengambil data pemantauan dewan guru & keaktifan pengajaran digital.
     */
    public function getMonitoringGuruData(Request $request): array
    {
        $search = trim($request->get('search', ''));

        $query = User::where('role', 'guru')
            ->withCount(['materials', 'videos']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $teachers = $query->get();

        // Gunakan koleksi yang sudah ada — tidak perlu query count terpisah
        $totalTeachers = $search
            ? User::where('role', 'guru')->count()   // count semua (bukan hanya hasil filter)
            : $teachers->count();
        $totalVideosUploaded = EducationalVideo::count();
        $totalMaterialsUploaded = LearningMaterial::count();

        return compact(
            'teachers',
            'search',
            'totalTeachers',
            'totalVideosUploaded',
            'totalMaterialsUploaded'
        );
    }

    /**
     * Mengambil data supervisi media pembelajaran (video & modul materi).
     * Mendelegasikan ke GuruService::getLearningContentData() agar tidak ada duplikasi query.
     */
    public function getMonitoringPembelajaranData(Request $request): array
    {
        return $this->guruService->getLearningContentData($request, withClassroomOptions: true);
    }

    /**
     * Mengambil data pemantauan pendaftaran PPDB Online.
     */
    public function getMonitoringPpdbData(Request $request): array
    {
        $status = $request->get('status', 'all');
        $track = $request->get('track', 'all');
        $search = trim($request->get('search', ''));
        $isPrint = $request->boolean('print', false);

        $query = PpdbRegistration::query();

        $statusGroups = [
            'menunggu' => ['pending', 'menunggu'],
            'diterima' => ['accepted', 'approved', 'diterima'],
            'ditolak' => ['rejected', 'ditolak'],
        ];

        $statusValues = $statusGroups[$status] ?? null;

        if ($status && $status !== 'all') {
            $statusValues
                ? $query->whereIn('status', $statusValues)
                : $query->where('status', $status);
        }
        if ($track && $track !== 'all') {
            $query->where('registration_track', $track);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('previous_school', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        $registrations = $query->latest()->get();

        // Semua aggregate PPDB dalam satu query
        $ppdbAgg = PpdbRegistration::query()
            ->selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN status IN ('pending','menunggu') THEN 1 ELSE 0 END) as total_pending,
                SUM(CASE WHEN status IN ('accepted','approved','diterima') THEN 1 ELSE 0 END) as total_approved,
                SUM(CASE WHEN status IN ('rejected','ditolak') THEN 1 ELSE 0 END) as total_rejected,
                SUM(CASE WHEN gender = 'L' THEN 1 ELSE 0 END) as total_laki,
                SUM(CASE WHEN gender = 'P' THEN 1 ELSE 0 END) as total_perempuan
            ")
            ->first();

        $totalAll      = (int) $ppdbAgg->total_all;
        $totalPending  = (int) $ppdbAgg->total_pending;
        $totalApproved = (int) $ppdbAgg->total_approved;
        $totalRejected = (int) $ppdbAgg->total_rejected;
        $totalLaki     = (int) $ppdbAgg->total_laki;
        $totalPerempuan= (int) $ppdbAgg->total_perempuan;

        return compact(
            'registrations',
            'status',
            'track',
            'search',
            'isPrint',
            'totalAll',
            'totalPending',
            'totalApproved',
            'totalRejected',
            'totalLaki',
            'totalPerempuan'
        );
    }

    /**
     * Mengambil metrik sistem & parameter server untuk supervisi teknis.
     */
    public function getMonitoringSistemData(): array
    {
        // Ambil semua role sekaligus lewat satu query aggregate
        $userRoleCounts = User::query()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN role = 'guru' THEN 1 ELSE 0 END) as guru,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin,
                SUM(CASE WHEN role IN ('kepala_sekolah','kepsek') THEN 1 ELSE 0 END) as kepsek
            ")
            ->first();

        $stats = [
            'users_total'         => (int) $userRoleCounts->total,
            'guru_count'          => (int) $userRoleCounts->guru,
            'admin_count'         => (int) $userRoleCounts->admin,
            'kepsek_count'        => (int) $userRoleCounts->kepsek,
            'students_count'      => Student::count(),
            'videos_count'        => EducationalVideo::count(),
            'materials_count'     => LearningMaterial::count(),
            'ppdb_count'          => PpdbRegistration::count(),
            'announcements_count' => Announcement::count(),
            'active_announcements'=> Announcement::active()->count(),
        ];

        $serverInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database' => config('database.default'),
            'app_env' => config('app.env'),
            'app_url' => config('app.url'),
            'timezone' => config('app.timezone'),
        ];

        return compact('stats', 'serverInfo');
    }
}
