<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use function Pest\Laravel\options;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::withCount(['views'])->withCount(['likes'])->whereHas('expert.user', function ($e) {
            $e->where('id', Auth::id());
        })->latest()->get();

        return view('expert.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('expert.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'image'       => 'nullable|image|max:2048',
            'status'      => 'required|in:draft,published',
        ]);

        $slug = Str::slug($request->title);

        if ( Blog::where('slug', $slug)->exists() ) {
            $slug .= '-' . time();
        }

        $imagePath = null;
        if ( $request->hasFile('image') ) {
            $file = $request->file('image');
            $imagePath = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/blogs'), $imagePath);
        }

        $expert = auth()->user()->expert;

        Blog::create([
            'expert_id'   => $expert->id,
            'title'       => $request->title,
            'slug'        => $slug,
            'description' => $request->description,
            'image'       => $imagePath,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('expert.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    public function show(Blog $blog)
    {
        $blog->loadCount(['views','likes']);

        $this->authorizeBlog($blog);

        return view('expert.blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $this->authorizeBlog($blog);

        return view('expert.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $this->authorizeBlog($blog);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'status'      => 'required|in:draft,published',
        ]);

        if ( $request->hasFile('image') ) {
            $file = $request->file('image');
            $coverImage = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/blogs'), $coverImage);
            $blog->image = $coverImage;
        }

        $blog->update([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('expert.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $this->authorizeBlog($blog);

        $blog->delete();

        return redirect()
            ->route('expert.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    private function authorizeBlog(Blog $blog)
    {
        if ( optional(optional($blog->expert)->user)->id !== Auth::id() ) {
            abort(403);
        }
    }
}
