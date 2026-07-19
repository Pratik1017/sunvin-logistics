@extends('layouts.admin')
@section('title', 'Create Blog Post | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<h1 class="display-font text-3xl font-bold text-slate-900">Create Blog Post</h1>

<form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 rounded-2xl border border-slate-200 bg-white p-6">
    @csrf
    <input name="title" value="{{ old('title') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Post title" required>
    <textarea name="excerpt" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Short excerpt" required>{{ old('excerpt') }}</textarea>
    <textarea name="content" rows="12" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Full content" required>{{ old('content') }}</textarea>

    <div class="grid gap-4 md:grid-cols-2">
        <input name="cover_image" value="{{ old('cover_image') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Existing image path e.g. assets/images/blog/example.jpg">
        <input name="cover_image_upload" type="file" accept="image/*" class="rounded-xl border border-slate-300 px-4 py-3 text-sm">
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <select name="status" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
            <option value="draft" @selected(old('status') === 'draft')>Draft</option>
            <option value="published" @selected(old('status') === 'published')>Published</option>
        </select>
        <input name="published_at" type="datetime-local" value="{{ old('published_at') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm">
    </div>

    <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Save Post</button>
</form>
</div>
@endsection
