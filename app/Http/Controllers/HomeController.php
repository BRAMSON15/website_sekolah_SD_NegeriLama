<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\EducationalVideo;
use App\Models\Feature;
use App\Models\LearningMaterial;
use App\Models\User;
use App\Services\GuruService;
use App\Services\WebsiteContentService;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function __construct(
        protected WebsiteContentService $websiteService,
        protected GuruService $guruService
    ) {}

    private function getSettings()
    {
        return $this->websiteService->getSettings();
    }

    public function index()
    {
        $settings = $this->getSettings();
        $announcements = Announcement::active()->take(5)->get();
        $features = Feature::orderBy('order', 'asc')->get();

        $stats = [
            'students'  => User::where('role', 'siswa')->count(),
            'teachers'  => User::where('role', 'guru')->count(),
            'videos'    => EducationalVideo::count(),
            'materials' => LearningMaterial::count(),
        ];

        return view('welcome', compact('settings', 'announcements', 'features', 'stats'));
    }

    public function profil()
    {
        $settings = $this->getSettings();
        return view('pages.profil', compact('settings'));
    }

    public function akademik(Request $request)
    {
        $settings = $this->getSettings();

        $contentData = $this->guruService->getLearningContentData($request);

        // Daftar kelas statis untuk halaman publik (tidak bergantung DB classrooms)
        $availableClasses = ['Semua Kelas', 'Kelas 4A', 'Kelas 5A', 'Kelas 6B'];

        return view('pages.akademik', array_merge(
            ['settings' => $settings, 'availableClasses' => $availableClasses],
            $contentData
        ));
    }

    public function downloadMateri(LearningMaterial $material)
    {
        $material->increment('downloads');

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            return Storage::disk('public')->download($material->file_path);
        }

        return response($material->title . "\n\nMateri Pembelajaran " . $material->subject . "\n" . $material->class_level . "\n\n" . $material->description)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . str()->slug($material->title) . '.txt"');
    }

    public function fasilitas()
    {
        $settings = $this->getSettings();
        return view('pages.fasilitas', compact('settings'));
    }

    public function ppdb()
    {
        $settings = $this->getSettings();
        return view('pages.ppdb', compact('settings'));
    }

    public function pengumuman()
    {
        $settings = $this->getSettings();
        $announcements = Announcement::active()->paginate(10);
        return view('pages.pengumuman', compact('settings', 'announcements'));
    }

    public function detailPengumuman($slug)
    {
        $settings = $this->getSettings();
        $announcement = Announcement::where('slug', $slug)->firstOrFail();
        $recentAnnouncements = Announcement::active()->where('id', '!=', $announcement->id)->take(5)->get();
        return view('pages.detail-pengumuman', compact('settings', 'announcement', 'recentAnnouncements'));
    }

    public function kontak()
    {
        $settings = $this->getSettings();
        return view('pages.kontak', compact('settings'));
    }
}
