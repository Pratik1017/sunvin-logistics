@extends('layouts.app')
@section('title', $post->title . ' | AGC Blog')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<article class="reveal mx-auto max-w-4xl rounded-3xl border border-slate-200 bg-white p-6 md:p-8">
    <p class="text-xs font-semibold uppercase tracking-wide text-primary-600">Published {{ $post->published_at?->format('d M Y') }}</p>
    <h1 class="display-font mt-2 text-4xl font-bold text-slate-900">{{ $post->title }}</h1>
    <p class="mt-2 text-sm text-slate-500">By {{ $post->author?->name ?? 'AGC Editorial Team' }}</p>

    @if($post->cover_image)
        <img src="{{ asset($post->cover_image) }}" alt="{{ $post->title }}" class="mt-6 h-72 w-full rounded-2xl border border-slate-200 object-cover md:h-96">
    @endif

    <div class="prose prose-slate mt-6 max-w-none leading-relaxed text-slate-700">
        {!! nl2br(e($post->content)) !!}
    </div>

    <div class="mt-8 border-t border-slate-200 pt-5">
        <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-primary-700 transition hover:text-primary-500">Back to all posts &rarr;</a>
    </div>
</article>
</div>
@endsection
