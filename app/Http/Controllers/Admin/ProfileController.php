<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(): JsonResponse
    {
        $profile = Profile::with('socialLinks')->find(1);
        if (! $profile) {
            $profile = new Profile(['name' => 'Your Name']);
            $profile->id = 1;
            $profile->save();
            $profile->load('socialLinks');
        }

        return response()->json($profile);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'current_address' => ['nullable', 'string', 'max:255'],
            'marital_status' => ['nullable', 'in:Single,Married'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'headline' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'photo_url' => ['nullable', 'string', 'max:10000'],
            'logo_url' => ['nullable', 'string', 'max:255'],
            'logo_file' => ['nullable', 'image', 'max:4096'],
            'photo_files' => ['nullable', 'array'],
            'photo_files.*' => ['image', 'max:4096'],
            'social_links' => ['array'],
            'social_links.*.id' => ['nullable', 'integer', 'exists:social_links,id'],
            'social_links.*.platform' => ['required', 'string', 'max:100'],
            'social_links.*.label' => ['nullable', 'string', 'max:100'],
            'social_links.*.url' => ['required', 'url', 'max:255'],
            'social_links.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $profile = Profile::find(1);
        if (! $profile) {
            $profile = new Profile(['name' => 'Your Name']);
            $profile->id = 1;
            $profile->save();
        }
        $profile->update(collect($validated)->except(['social_links', 'logo_file', 'photo_files'])->all());

        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('logos', 'public');
            $profile->update(['logo_url' => Storage::url($path)]);
        }

        if ($request->hasFile('photo_files')) {
            $existing = collect(preg_split('/[\r\n,]+/', (string) ($profile->photo_url ?? '')))
                ->map(fn ($url) => trim($url))
                ->filter();

            $uploaded = collect($request->file('photo_files'))
                ->map(function ($file): string {
                    $path = $file->store('photos', 'public');
                    return Storage::url($path);
                });

            $photoUrls = $existing
                ->merge($uploaded)
                ->unique()
                ->values()
                ->implode(PHP_EOL);

            $profile->update(['photo_url' => $photoUrls]);
        }

        if (isset($validated['social_links'])) {
            $keepIds = collect($validated['social_links'])
                ->pluck('id')
                ->filter()
                ->all();

            $profile->socialLinks()->whereNotIn('id', $keepIds)->delete();

            foreach ($validated['social_links'] as $index => $socialLink) {
                $profile->socialLinks()->updateOrCreate(
                    ['id' => $socialLink['id'] ?? null],
                    [
                        'platform' => $socialLink['platform'],
                        'label' => $socialLink['label'] ?? null,
                        'url' => $socialLink['url'],
                        'sort_order' => $socialLink['sort_order'] ?? $index,
                    ]
                );
            }
        }

        return response()->json($profile->fresh('socialLinks'));
    }
}
