<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\Feature;
use Illuminate\Support\Str;

class InformationService
{
    public function getAnnouncements()
    {
        return Announcement::latest('published_at')->paginate(10);
    }

    public function getFeatures()
    {
        return Feature::orderBy('order')->orderBy('title')->paginate(10);
    }

    public function createAnnouncement(array $data): Announcement
    {
        $data['slug'] = $this->uniqueSlug($data['title']);
        return Announcement::create($data);
    }

    public function updateAnnouncement(Announcement $announcement, array $data): Announcement
    {
        $data['slug'] = $this->uniqueSlug($data['title'], $announcement->id);
        $announcement->update($data);
        return $announcement;
    }

    public function deleteAnnouncement(Announcement $announcement): void
    {
        $announcement->delete();
    }

    public function createFeature(array $data): Feature
    {
        return Feature::create($data);
    }

    public function updateFeature(Feature $feature, array $data): Feature
    {
        $feature->update($data);
        return $feature;
    }

    public function deleteFeature(Feature $feature): void
    {
        $feature->delete();
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'pengumuman';
        $slug = $base;
        $counter = 2;

        while (Announcement::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
