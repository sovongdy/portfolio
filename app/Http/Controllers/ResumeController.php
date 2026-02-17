<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Contracts\View\View;

class ResumeController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::with(['socialLinks', 'experiences', 'educations', 'certificates'])->find(1);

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

        return view('resume', [
            'profile' => $profile,
            'timeline' => $timeline,
            'certificates' => $profile?->certificates?->values() ?? collect(),
        ]);
    }
}
