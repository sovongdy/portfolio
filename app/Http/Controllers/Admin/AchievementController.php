<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AchievementController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Achievement::query()
                ->orderBy('sort_order')
                ->orderByDesc('achieved_at')
                ->latest('id')
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateRequest($request);

        $achievement = Achievement::create([
            ...$validated,
            'profile_id' => 1,
        ]);

        return response()->json($achievement, 201);
    }

    public function show(Achievement $achievement): JsonResponse
    {
        return response()->json($achievement);
    }

    public function update(Request $request, Achievement $achievement): JsonResponse
    {
        $validated = $this->validateRequest($request);
        $achievement->update($validated);

        return response()->json($achievement);
    }

    public function destroy(Achievement $achievement): JsonResponse
    {
        $achievement->delete();

        return response()->json(status: 204);
    }

    private function validateRequest(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'project_url' => ['nullable', 'string', 'max:255'],
            'achieved_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        if (! empty($data['project_url']) && ! preg_match('/^https?:\/\//i', $data['project_url'])) {
            $data['project_url'] = 'https://' . $data['project_url'];
        }

        return $data;
    }
}
