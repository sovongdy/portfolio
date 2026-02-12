<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Education::query()->orderByDesc('start_date')->orderBy('sort_order')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'school' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['boolean'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $education = Education::create([
            ...$validated,
            'profile_id' => 1,
            'is_current' => $validated['is_current'] ?? false,
            'description' => $this->sanitizeDescription($validated['description'] ?? null),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json($education, 201);
    }

    public function show(Education $education): JsonResponse
    {
        return response()->json($education);
    }

    public function update(Request $request, Education $education): JsonResponse
    {
        $validated = $request->validate([
            'school' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['boolean'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $education->update([
            ...$validated,
            'is_current' => $validated['is_current'] ?? false,
            'description' => $this->sanitizeDescription($validated['description'] ?? null),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json($education);
    }

    public function destroy(Education $education): JsonResponse
    {
        $education->delete();

        return response()->json(status: 204);
    }

    private function sanitizeDescription(?string $description): ?string
    {
        if ($description === null) {
            return null;
        }

        return strip_tags($description, '<p><br><strong><b><em><i><ul><ol><li><a><h3>');
    }
}
