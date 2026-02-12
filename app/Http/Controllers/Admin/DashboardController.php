<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'counts' => [
                'experiences' => Experience::count(),
                'educations' => Education::count(),
                'posts' => Post::count(),
                'published_posts' => Post::where('status', 'published')->count(),
                'achievements' => Achievement::count(),
            ],
        ]);
    }
}
