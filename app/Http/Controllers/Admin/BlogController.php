<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::latest()->paginate(12);

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|string|max:255',
            'cover_image_upload' => 'nullable|image|max:4096',
        ]);

        $slug = Str::slug($data['title']);
        $baseSlug = $slug;
        $suffix = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        $cover = $data['cover_image'] ?? null;
        if ($request->hasFile('cover_image_upload')) {
            File::ensureDirectoryExists(public_path('uploads/blogs'));
            $name = now()->format('YmdHis') . '-' . Str::random(6) . '.' . $request->file('cover_image_upload')->getClientOriginalExtension();
            $request->file('cover_image_upload')->move(public_path('uploads/blogs'), $name);
            $cover = 'uploads/blogs/' . $name;
        }

        BlogPost::create([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'cover_image' => $cover,
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null,
            'author_id' => Auth::id(),
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blog)
    {
        return view('admin.blog.edit', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|string|max:255',
            'cover_image_upload' => 'nullable|image|max:4096',
        ]);

        $slug = Str::slug($data['title']);
        $baseSlug = $slug;
        $suffix = 1;
        while (BlogPost::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        $cover = $data['cover_image'] ?? $blog->cover_image;
        if ($request->hasFile('cover_image_upload')) {
            File::ensureDirectoryExists(public_path('uploads/blogs'));
            $name = now()->format('YmdHis') . '-' . Str::random(6) . '.' . $request->file('cover_image_upload')->getClientOriginalExtension();
            $request->file('cover_image_upload')->move(public_path('uploads/blogs'), $name);
            $cover = 'uploads/blogs/' . $name;
        }

        $blog->update([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'cover_image' => $cover,
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published'
                ? ($data['published_at'] ?? ($blog->published_at ?? now()))
                : null,
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();

        return back()->with('success', 'Blog post deleted successfully.');
    }
}
