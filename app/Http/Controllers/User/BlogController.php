<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with(['expert.user'])->where('status', 'published')
            ->where('is_active', true)
            ->withCount(['likes', 'views'])
            ->latest()
            ->paginate(9);

        return view('user.blogs.index', compact('blogs'));
    }

    public function show($slug)
    {
        $ip = request()->ip();

        $blog = Blog::with(['expert.user'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('is_active', true)
            ->firstOrFail();


        BlogView::create(['user_id' => Auth::id(),'blog_id' => $blog->id,'ip_address' => $ip]);

        $blog->loadCount(['likes','views']);

        $isLiked = Auth::check()
            ? $blog->likedByUsers()->where('user_id', Auth::id())->exists()
            : false;

        return view('user.blogs.show', compact('blog', 'isLiked'));
    }

    public function toggleLike(Blog $blog)
    {
        $user = auth()->user();

        if ($blog->likedByUsers()->where('user_id', $user->id)->exists()) {
            $blog->likedByUsers()->detach($user->id);
            $liked = false;
        } else {
            $blog->likedByUsers()->attach($user->id);
            $liked = true;
        }

        return response()->json([
            'liked'       => $liked,
            'likes_count' => $blog->likes()->count(),
        ]);
    }
}
