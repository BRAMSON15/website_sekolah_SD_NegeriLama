<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\EducationalVideo;
use App\Models\LearningMaterial;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GuruService
{
    /* -------------------------------------------------------------
     * 1. DASHBOARD GURU
     * ------------------------------------------------------------- */
    public function getDashboardData($user): array
    {
        $studentCounts = Student::query()
            ->selectRaw('class_name, COUNT(*) as students_count')
            ->groupBy('class_name')
            ->pluck('students_count', 'class_name');
        $managedClasses = Classroom::with('teacher:id,name,subject')
            ->where('teacher_id', $user->id)
            ->get()
            ->keyBy('name');
        $classNames = $managedClasses->keys()->sort()->values();

        $stats = [
            'classes' => $classNames->count(),
            'materials' => LearningMaterial::where('user_id', $user->id)->count(),
            'videos' => EducationalVideo::where('user_id', $user->id)->count(),
            'announcements' => Announcement::active()->count(),
        ];

        $featuredVideo = EducationalVideo::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->first();
        $recentMaterials = LearningMaterial::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        $classesList = $classNames
            ->map(function ($name) use ($user, $studentCounts, $managedClasses) {
                $classroom = $managedClasses->get($name);
                $badge = str_replace('Kelas ', '', $name);
                $badgeColor = str_contains($badge, '4') ? 'cyan' : (str_contains($badge, '5') ? 'purple' : 'orange');

                return [
                    'name' => $name,
                    'badge' => $badge,
                    'badge_color' => $badgeColor,
                    'students_count' => $studentCounts->get($name, 0),
                    'subject' => $classroom?->teacher?->subject ?: $user->subject ?: 'Guru Pengajar',
                ];
            });

        return compact('stats', 'featuredVideo', 'recentMaterials', 'classesList');
    }

    public function getClassrooms(Request $request, int $teacherId)
    {
        $query = Classroom::where('teacher_id', $teacherId)->withCount('students');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('room', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        return $query->orderBy('name')->get();
    }

    public function getMaterialTotal(int $teacherId): int
    {
        return LearningMaterial::where('user_id', $teacherId)->count();
    }

    public function storeClassroom(array $data, int $teacherId): Classroom
    {
        $data['teacher_id'] = $teacherId;
        return Classroom::create($data);
    }

    public function updateClassroom(Classroom $classroom, array $data, int $teacherId): void
    {
        $oldName = $classroom->name;

        DB::transaction(function () use ($classroom, $data, $oldName, $teacherId): void {
            $classroom->update($data);
            if ($oldName !== $data['name']) {
                Student::where('class_name', $oldName)->update(['class_name' => $data['name']]);
                LearningMaterial::where('user_id', $teacherId)->where('class_level', $oldName)->update(['class_level' => $data['name']]);
                EducationalVideo::where('user_id', $teacherId)->where('class_level', $oldName)->update(['class_level' => $data['name']]);
                Assignment::where('user_id', $teacherId)->where('class_level', $oldName)->update(['class_level' => $data['name']]);
            }
        });

        $version = (int) Cache::get('learning_content_cache_version', 1);
        Cache::put('learning_content_cache_version', $version + 1, now()->addDays(7));
    }

    public function deleteClassroom(Classroom $classroom): bool
    {
        if ($classroom->students()->exists()) {
            return false;
        }

        $classroom->delete();
        return true;
    }

    /* -------------------------------------------------------------
     * 2. MATERI PEMBELAJARAN
     * ------------------------------------------------------------- */
    public function getMaterials(Request $request, int $teacherId)
    {
        $query = LearningMaterial::where('user_id', $teacherId);

        if ($request->filled('class')) {
            $query->where('class_level', trim((string) $request->class));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('subject', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        return $query->latest()->get();
    }

    public function getMaterialClassCounts(int $teacherId): Collection
    {
        return LearningMaterial::where('user_id', $teacherId)
            ->selectRaw('TRIM(class_level) as class_name, COUNT(*) as total')
            ->groupBy('class_name')
            ->pluck('total', 'class_name');
    }

    public function getClassOptions(int $teacherId): Collection
    {
        $schoolClasses = Classroom::query()
            ->orderBy('name')
            ->pluck('name');

        if ($schoolClasses->isEmpty()) {
            $schoolClasses = collect(['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6']);
        }

        $usedInMaterials = LearningMaterial::where('user_id', $teacherId)
            ->whereNotNull('class_level')
            ->distinct()
            ->pluck('class_level');

        $usedInVideos = EducationalVideo::where('user_id', $teacherId)
            ->whereNotNull('class_level')
            ->distinct()
            ->pluck('class_level');

        return $schoolClasses
            ->merge($usedInMaterials)
            ->merge($usedInVideos)
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '' && strcasecmp($name, 'Semua Kelas') !== 0)
            ->unique()
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    public function storeMaterial(array $data, $file, int $userId): LearningMaterial
    {
        $filePath = null;
        $fileSize = '1.2 MB';
        $fileType = $data['file_type'] ?? 'PDF Dokumen';

        if ($file) {
            $extension = strtolower($file->getClientOriginalExtension());
            $filePath = $file->storeAs('materi', Str::uuid().'.'.$extension, 'public');
            $fileSize = round($file->getSize() / 1024 / 1024, 1).' MB';
            if ($extension === 'pdf') {
                $fileType = 'PDF Dokumen';
            } elseif (in_array($extension, ['doc', 'docx'])) {
                $fileType = 'DOCX Lembar Kerja';
            } elseif (in_array($extension, ['ppt', 'pptx'])) {
                $fileType = 'PPTX Presentasi';
            } else {
                $fileType = strtoupper($extension).' Berkas';
            }
        }

        $material = LearningMaterial::create([
            'user_id' => $userId,
            'title' => $data['title'],
            'subject' => $data['subject'],
            'class_level' => trim((string) $data['class_level']),
            'description' => $data['description'] ?? 'Materi pembelajaran mandiri peserta didik.',
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'downloads' => 0,
        ]);

        $this->invalidateLearningContentCache();

        return $material;
    }

    public function downloadMaterial(LearningMaterial $material)
    {
        $material->increment('downloads');
        $this->invalidateLearningContentCache();

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            return Storage::disk('public')->download($material->file_path);
        }

        return response($material->title."\n\nMateri Pembelajaran ".$material->subject."\n".$material->class_level."\n\n".$material->description)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="'.str()->slug($material->title).'.txt"');
    }

    public function deleteMaterial(LearningMaterial $material): void
    {
        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();
        $this->invalidateLearningContentCache();
    }

    /* -------------------------------------------------------------
     * 3. VIDEO EDUKASI (YOUTUBE & GOOGLE DRIVE)
     * ------------------------------------------------------------- */
    public function getVideoGallery(Request $request, int $teacherId): array
    {
        $query = EducationalVideo::where('user_id', $teacherId);

        if ($request->filled('search')) {
            $keyword = trim($request->get('search'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('subject', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('class_level')) {
            $query->where('class_level', trim((string) $request->get('class_level')));
        }

        if ($request->filled('source_type') && in_array($request->get('source_type'), ['youtube', 'google_drive'])) {
            $query->where('source_type', $request->get('source_type'));
        }

        $videos = $query->latest()->get();

        $activeVideoId = $request->get('play');
        $matchedVideo = $activeVideoId ? $videos->firstWhere('id', (int) $activeVideoId) : null;
        $activeVideo = $matchedVideo ?: $videos->first();

        if ($matchedVideo && $request->has('play')) {
            $matchedVideo->increment('views_count');
        }

        // Gunakan aggregate SQL terisolasi per guru — tidak load seluruh tabel ke memori
        $baseQuery = EducationalVideo::where('user_id', $teacherId);
        $stats = [
            'total'        => (clone $baseQuery)->count(),
            'youtube'      => (clone $baseQuery)->where('source_type', 'youtube')->count(),
            'google_drive' => (clone $baseQuery)->where('source_type', 'google_drive')->count(),
            'views'        => (int) (clone $baseQuery)->sum('views_count'),
        ];

        $classCounts = (clone $baseQuery)
            ->selectRaw('TRIM(class_level) as class_name, COUNT(*) as total')
            ->groupBy('class_name')
            ->pluck('total', 'class_name');

        return compact('videos', 'activeVideo', 'stats', 'classCounts');
    }

    public function sanitizeVideoUrl(string $url): string
    {
        $url = trim($url);
        if (preg_match('/src=["\']([^"\']+)["\']/', $url, $matches)) {
            $url = $matches[1];
        }

        return $url;
    }

    public function detectSourceType(string $url, ?string $selectedType = null): string
    {
        if ($selectedType && in_array($selectedType, ['youtube', 'google_drive'])) {
            return $selectedType;
        }

        if (str_contains($url, 'drive.google.com') || str_contains($url, 'docs.google.com')) {
            return 'google_drive';
        }

        return 'youtube';
    }

    public function storeVideo(array $data, int $userId): EducationalVideo
    {
        $rawUrl = $this->sanitizeVideoUrl($data['video_url'] ?? $data['youtube_url'] ?? '');
        $sourceType = $this->detectSourceType($rawUrl, $data['source_type'] ?? null);

        $video = EducationalVideo::create([
            'user_id' => $userId,
            'title' => $data['title'],
            'subject' => $data['subject'],
            'class_level' => trim((string) $data['class_level']),
            'source_type' => $sourceType,
            'video_url' => $rawUrl,
            'youtube_url' => $rawUrl,
            'duration' => $data['duration'],
            'description' => $data['description'] ?? 'Video edukasi pembelajaran interaktif.',
            'views_count' => 0,
        ]);

        $this->invalidateLearningContentCache();

        return $video;
    }

    public function updateVideo(EducationalVideo $video, array $data): EducationalVideo
    {
        $rawUrl = $this->sanitizeVideoUrl($data['video_url'] ?? $data['youtube_url'] ?? $video->effective_url);
        $sourceType = $this->detectSourceType($rawUrl, $data['source_type'] ?? null);

        $video->update([
            'title' => $data['title'],
            'subject' => $data['subject'],
            'class_level' => trim((string) $data['class_level']),
            'source_type' => $sourceType,
            'video_url' => $rawUrl,
            'youtube_url' => $rawUrl,
            'duration' => $data['duration'],
            'description' => $data['description'] ?? $video->description,
        ]);

        $this->invalidateLearningContentCache();

        return $video;
    }

    public function deleteVideo(EducationalVideo $video): void
    {
        $video->delete();
        $this->invalidateLearningContentCache();
    }

    /* -------------------------------------------------------------
     * 5. KONTEN PEMBELAJARAN PUBLIK (dipakai HomeController & KepalaSekolahService)
     * ------------------------------------------------------------- */

    /**
     * Query video & materi dengan filter tab/class/search yang dapat digunakan
     * baik di halaman publik maupun halaman monitoring kepsek.
     *
     * @param  Request  $request
     * @param  bool     $withClassroomOptions  Sertakan daftar kelas dari tabel classrooms
     * @return array
     */
    public function getLearningContentData(Request $request, bool $withClassroomOptions = false): array
    {
        if ($withClassroomOptions) {
            return $this->buildLearningContentData($request, true);
        }

        $tab = (string) $request->get('tab', 'all');
        $classLevel = (string) ($request->get('class_level') ?? '');
        $search = trim((string) $request->get('search', ''));
        $version = (int) Cache::get('learning_content_cache_version', 1);
        $key = 'public_learning_content:'.$version.':'
            .sha1($tab.'|'.$classLevel.'|'.$search);

        return Cache::remember($key, 300, fn () => $this->buildLearningContentData($request, false));
    }

    private function buildLearningContentData(Request $request, bool $withClassroomOptions = false): array
    {
        $tab        = $request->get('tab', 'all');
        $classLevel = $request->get('class_level');
        $search     = trim($request->get('search', ''));

        // --- Video query ---
        $videoQuery = EducationalVideo::with('user');
        if ($classLevel && $classLevel !== 'Semua Kelas') {
            $videoQuery->where('class_level', $classLevel);
        }
        if ($search) {
            $videoQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        $videos = ($tab === 'materi') ? collect() : $videoQuery->latest()->get();

        // --- Material query ---
        $materialQuery = LearningMaterial::with('user');
        if ($classLevel && $classLevel !== 'Semua Kelas') {
            $materialQuery->where('class_level', $classLevel);
        }
        if ($search) {
            $materialQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        $materials = ($tab === 'video') ? collect() : $materialQuery->latest()->get();

        // Count tanpa memuat ulang data menggunakan aggregate SQL
        [$totalVideoCount, $totalMaterialCount] = $this->countFilteredContent($classLevel, $search);
        $totalDownloads  = LearningMaterial::sum('downloads');
        $totalCombined   = $totalVideoCount + $totalMaterialCount;

        $result = compact(
            'tab', 'classLevel', 'search',
            'videos', 'materials',
            'totalVideoCount', 'totalMaterialCount',
            'totalDownloads', 'totalCombined'
        );

        if ($withClassroomOptions) {
            $result['availableClasses'] = Classroom::orderBy('name')
                ->pluck('name')
                ->prepend('Semua Kelas')
                ->all();
        }

        return $result;
    }

    private function invalidateLearningContentCache(): void
    {
        $version = (int) Cache::get('learning_content_cache_version', 1);
        Cache::put('learning_content_cache_version', $version + 1, now()->addDays(7));
    }

    /**
     * Hitung jumlah video dan materi sesuai filter aktif tanpa memuat baris data.
     */
    private function countFilteredContent(?string $classLevel, string $search): array
    {
        $videoQuery = EducationalVideo::query();
        $materialQuery = LearningMaterial::query();

        if ($classLevel && $classLevel !== 'Semua Kelas') {
            $videoQuery->where('class_level', $classLevel);
            $materialQuery->where('class_level', $classLevel);
        }

        if ($search) {
            $videoQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
            $materialQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return [
            $videoQuery->count(),
            $materialQuery->count(),
        ];
    }

    /* -------------------------------------------------------------
     * 4. PENGUMUMAN GURU
     * ------------------------------------------------------------- */

    public function getPengumuman(int $perPage = 10)
    {
        return Announcement::active()->latest('published_at')->paginate($perPage);
    }
}
