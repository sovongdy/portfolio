<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Post;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::query()
            ->with(['socialLinks', 'experiences', 'educations', 'achievements', 'certificates'])
            ->find(1);

        $posts = Post::query()
            ->published()
            ->latest('published_at')
            ->limit(12)
            ->get();

        $achievements = Achievement::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('achieved_at')
            ->latest('id')
            ->limit(12)
            ->get();

        $timeline = $this->buildTimeline($profile);
        $certificates = $profile?->certificates?->values() ?? collect();

        return view('home', compact('profile', 'posts', 'timeline', 'achievements', 'certificates'));
    }

    private function buildTimeline(?Profile $profile): Collection
    {
        if (! $profile) {
            return collect();
        }

        $experiences = $profile->experiences->map(fn ($item): array => [
            'type' => 'experience',
            'title' => $item->role,
            'subtitle' => $item->company,
            'location' => $item->location,
            'start_date' => $item->start_date,
            'end_date' => $item->end_date,
            'is_current' => $item->is_current,
            'description' => $item->description,
        ]);

        $educations = $profile->educations->map(fn ($item): array => [
            'type' => 'education',
            'title' => $item->degree ?: 'Education',
            'subtitle' => $item->school,
            'location' => $item->location,
            'start_date' => $item->start_date,
            'end_date' => $item->end_date,
            'is_current' => $item->is_current,
            'description' => $item->description,
        ]);

        return $experiences
            ->merge($educations)
            ->sortByDesc(fn (array $row) => $row['start_date'])
            ->values();
    }
}
