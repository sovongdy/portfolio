<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Certificate::query()->orderByDesc('issued_at')->orderBy('sort_order')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'issued_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:issued_at'],
            'credential_id' => ['nullable', 'string', 'max:255'],
            'credential_url' => ['nullable', 'url', 'max:2048'],
            'certificate_image_url' => ['nullable', 'url', 'max:2048'],
            'certificate_image_file' => ['nullable', 'image', 'max:4096'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('certificate_image_file')) {
            $path = $request->file('certificate_image_file')->store('certificates', 'public');
            $validated['certificate_image_url'] = Storage::url($path);
        }

        $certificate = Certificate::create([
            ...$validated,
            'profile_id' => 1,
            'description' => $this->sanitizeDescription($validated['description'] ?? null),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json($certificate, 201);
    }

    public function show(Certificate $certificate): JsonResponse
    {
        return response()->json($certificate);
    }

    public function update(Request $request, Certificate $certificate): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'issued_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:issued_at'],
            'credential_id' => ['nullable', 'string', 'max:255'],
            'credential_url' => ['nullable', 'url', 'max:2048'],
            'certificate_image_url' => ['nullable', 'url', 'max:2048'],
            'certificate_image_file' => ['nullable', 'image', 'max:4096'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('certificate_image_file')) {
            $path = $request->file('certificate_image_file')->store('certificates', 'public');
            $validated['certificate_image_url'] = Storage::url($path);
        }

        $certificate->update([
            ...$validated,
            'description' => $this->sanitizeDescription($validated['description'] ?? null),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json($certificate);
    }

    public function destroy(Certificate $certificate): JsonResponse
    {
        $certificate->delete();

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
