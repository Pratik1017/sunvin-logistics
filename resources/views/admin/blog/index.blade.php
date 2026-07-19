@extends('layouts.admin')
@section('title', 'Blog Manager | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="display-font text-3xl font-bold text-slate-900">Blog Manager</h1>
        <p class="mt-1 text-sm text-slate-600">Publish logistics insights, updates, and company announcements.</p>
    </div>
    <a href="{{ route('admin.blog.create') }}" class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Create Post</a>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Author</th>
                <th class="px-4 py-3">Published</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($posts as $post)
                <tr>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-slate-800">{{ $post->title }}</p>
                        <p class="text-xs text-slate-500">/{{ $post->slug }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ strtoupper($post->status) }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $post->author?->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $post->published_at?->format('d M Y h:i A') ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold">View</a>
                            <a href="{{ route('admin.blog.edit', $post) }}" class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold">Edit</a>
                            <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" onsubmit="return confirm('Delete this blog post?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg bg-red-500 px-3 py-1 text-xs font-semibold text-white">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No blog posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
