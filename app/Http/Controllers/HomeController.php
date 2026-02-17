<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Post;
use App\Models\Profile;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::with(['socialLinks', 'experiences', 'educations', 'achievements', 'certificates'])->find(1);
        $posts = Post::published()->latest('published_at')->limit(12)->get();
        $achievements = Achievement::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('achieved_at')
            ->latest('id')
            ->limit(12)
            ->get();

        $timeline = collect();
        if ($profile) {
            $timeline = $profile->experiences
                ->map(function ($item): array {
                    return [
                        'type' => 'experience',
                        'title' => $item->role,
                        'subtitle' => $item->company,
                        'location' => $item->location,
                        'start_date' => $item->start_date,
                        'end_date' => $item->end_date,
                        'is_current' => $item->is_current,
                        'description' => $item->description,
                    ];
                })
                ->merge(
                    $profile->educations->map(function ($item): array {
                        return [
                            'type' => 'education',
                            'title' => $item->degree ?: 'Education',
                            'subtitle' => $item->school,
                            'location' => $item->location,
                            'start_date' => $item->start_date,
                            'end_date' => $item->end_date,
                            'is_current' => $item->is_current,
                            'description' => $item->description,
                        ];
                    })
                )
                ->sortByDesc(fn (array $row) => $row['start_date'])
                ->values();
        }

        $certificates = $profile?->certificates?->values() ?? collect();

        return view('home', compact('profile', 'posts', 'timeline', 'achievements', 'certificates'));
    }
}
