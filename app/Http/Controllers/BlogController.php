<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Profile;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $profile = Profile::find(1);
        $posts = Post::published()->latest('published_at')->paginate(9);

        return view('blog.index', compact('profile', 'posts'));
    }

    public function show(Post $post): View
    {
        abort_unless(
            $post->status === 'published',
            404
        );

        $profile = Profile::find(1);

        return view('blog.show', compact('profile', 'post'));
    }
}
