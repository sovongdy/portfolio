<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Post::query()->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateRequest($request);

        $postData = [
            ...$validated,
            'profile_id' => 1,
            'slug' => $validated['slug'] ?: $this->generateUniqueSlug($validated['title']),
            'published_at' => $validated['status'] === 'published'
                ? ($validated['published_at'] ?? now())
                : null,
        ];

        $postData['image_url'] = $this->buildImageUrlList(
            $validated['image_url'] ?? null,
            $request->file('image_files', [])
        );

        $post = Post::create($postData);

        return response()->json($post, 201);
    }

    public function show(Post $post): JsonResponse
    {
        return response()->json($post);
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        $validated = $this->validateRequest($request, $post->id);

        $postData = [
            ...$validated,
            'slug' => $validated['slug'] ?: $this->generateUniqueSlug($validated['title'], $post->id),
            'published_at' => $validated['status'] === 'published'
                ? ($validated['published_at'] ?? $post->published_at ?? now())
                : null,
        ];

        $postData['image_url'] = $this->buildImageUrlList(
            $validated['image_url'] ?? $post->image_url,
            $request->file('image_files', [])
        );

        $post->update($postData);

        return response()->json($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json(status: 204);
    }

    private function validateRequest(Request $request, ?int $postId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('posts', 'slug')->ignore($postId),
            ],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'image_url' => ['nullable', 'string', 'max:20000'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:4096'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);
    }

    private function buildImageUrlList(?string $imageUrlsInput, array $imageFiles = []): ?string
    {
        $manualUrls = collect(preg_split('/[\r\n,]+/', (string) $imageUrlsInput))
            ->map(fn ($url) => trim((string) $url))
            ->filter();

        $uploadedUrls = collect($imageFiles)
            ->filter()
            ->map(function ($file): string {
                $path = $file->store('posts', 'public');
                return Storage::url($path);
            });

        $allUrls = $manualUrls
            ->merge($uploadedUrls)
            ->unique()
            ->values();

        return $allUrls->isEmpty() ? null : $allUrls->implode(PHP_EOL);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Post::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
