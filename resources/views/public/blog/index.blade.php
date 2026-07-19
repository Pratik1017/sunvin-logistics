@extends('layouts.app')
@section('title', 'Logistics Blog | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<section class="reveal rounded-3xl border border-slate-200 bg-white/85 p-7">
    <span class="section-label">AGC Blog</span>
    <h1 class="display-font mt-4 text-4xl font-bold text-slate-900">Insights From Logistics Operations</h1>
    <p class="mt-2 text-sm text-slate-600">Industry updates, cargo strategy, hub excellence, and customer experience best practices.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('services') }}" class="btn-ghost">Explore Services</a>
        <a href="{{ route('contact') }}" class="btn-primary">Business Enquiry</a>
    </div>
</section>

<section class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
    @forelse($posts as $post)
        <article class="premium-card reveal overflow-hidden rounded-2xl">
            @if($post->cover_image)
                <img src="{{ asset($post->cover_image) }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
            @endif
            <div class="p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-primary-600">{{ $post->published_at?->format('d M Y') }}</p>
                <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $post->title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $post->excerpt }}</p>
                <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 inline-block text-sm font-semibold text-primary-700 transition hover:text-primary-500">Read full article &rarr;</a>
            </div>
        </article>
    @empty
        <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500">No blog posts published yet.</div>
    @endforelse
</section>

<div class="mt-6">{{ $posts->links() }}</div>
</div>
@endsection
