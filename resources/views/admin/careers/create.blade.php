@extends('layouts.admin')
@section('title', 'Post Job | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="display-font text-3xl font-bold text-slate-900">Post New Job</h1>
    <a href="{{ route('admin.careers.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Back To Careers</a>
</div>

<form method="POST" action="{{ route('admin.careers.store') }}" class="mt-6 grid gap-4 rounded-2xl border border-slate-200 bg-white p-6">
    @csrf

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Role Title</label>
            <input name="title" value="{{ old('title') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Operations Executive" required>
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Department</label>
            <input name="department" value="{{ old('department') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Operations" required>
            @error('department') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Location</label>
            <input name="location" value="{{ old('location') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Pune" required>
            @error('location') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Employment Type</label>
            <select name="employment_type" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
                <option value="">Select</option>
                @foreach(['Full-time', 'Part-time', 'Contract', 'Internship'] as $type)
                    <option value="{{ $type }}" @selected(old('employment_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('employment_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Openings</label>
            <input name="openings" type="number" min="1" max="999" value="{{ old('openings', 1) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
            @error('openings') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Experience Level</label>
            <input name="experience_level" value="{{ old('experience_level') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="2+ Years">
            @error('experience_level') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Salary Range</label>
            <input name="salary_range" value="{{ old('salary_range') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="4.5L - 6L CTC">
            @error('salary_range') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Role Description</label>
        <textarea name="description" rows="5" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Describe role, ownership and impact..." required>{{ old('description') }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Requirements</label>
            <textarea name="requirements" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Skills and must-haves...">{{ old('requirements') }}</textarea>
            @error('requirements') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Perks & Benefits</label>
            <textarea name="perks" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Perks and growth opportunities...">{{ old('perks') }}</textarea>
            @error('perks') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-300" @checked(old('is_active', true))>
        Publish this job immediately
    </label>

    <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Post Job</button>
</form>
</div>
@endsection
