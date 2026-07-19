@extends('layouts.admin')
@section('title', 'Edit Blog Post | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<h1 class="display-font text-3xl font-bold text-slate-900">Edit Blog Post</h1>

<form method="POST" action="{{ route('admin.blog.update', $post) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 rounded-2xl border border-slate-200 bg-white p-6">
    @csrf
    @method('PUT')
    <input name="title" value="{{ old('title', $post->title) }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Post title" required>
    <textarea name="excerpt" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Short excerpt" required>{{ old('excerpt', $post->excerpt) }}</textarea>
    <textarea name="content" rows="12" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Full content" required>{{ old('content', $post->content) }}</textarea>

    <div class="grid gap-4 md:grid-cols-2">
        <input name="cover_image" value="{{ old('cover_image', $post->cover_image) }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Existing image path e.g. assets/images/blog/example.jpg">
        <input name="cover_image_upload" type="file" accept="image/*" class="rounded-xl border border-slate-300 px-4 py-3 text-sm">
    </div>

    @if($post->cover_image)
        <img src="{{ asset($post->cover_image) }}" alt="Current cover" class="h-40 w-full rounded-xl border border-slate-200 object-cover md:w-96">
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <select name="status" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
        </select>
        <input name="published_at" type="datetime-local" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm">
    </div>

    <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl hover:shadow-primary-500/30 transition">Update Post</button>
</form>
</div>
@endsection
