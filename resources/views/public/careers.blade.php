@extends('layouts.app')
@section('title', 'Careers | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<section class="reveal relative overflow-hidden rounded-3xl border border-slate-200 p-8 md:p-10" style="background-image: linear-gradient(135deg, #fffbeb, #ffffff, #f0f9ff);">
    <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-amber-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-sky-200/40 blur-3xl"></div>

    <span class="section-label">Careers</span>
    <h1 class="display-font mt-4 max-w-3xl text-4xl font-bold leading-tight text-slate-900 md:text-5xl">Build High-Impact Logistics Careers With AGC Xpress</h1>
    <p class="mt-3 max-w-2xl text-sm text-slate-700 md:text-base">We are hiring operators, planners, supervisors, and problem-solvers who can keep large cargo networks moving with precision.</p>

    <div class="mt-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-white/70 bg-white/70 p-4 backdrop-blur">
            <p class="text-xs uppercase tracking-[0.15em] text-slate-500">Open Roles</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $careersStats['open_roles'] }}</p>
        </div>
        <div class="rounded-2xl border border-white/70 bg-white/70 p-4 backdrop-blur">
            <p class="text-xs uppercase tracking-[0.15em] text-slate-500">Departments</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $careersStats['departments'] }}</p>
        </div>
        <div class="rounded-2xl border border-white/70 bg-white/70 p-4 backdrop-blur">
            <p class="text-xs uppercase tracking-[0.15em] text-slate-500">Locations</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $careersStats['locations'] }}</p>
        </div>
    </div>
</section>

<section class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="display-font text-2xl font-bold text-slate-900">Current Openings</h2>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Updated Live</span>
        </div>

        @forelse($jobs as $job)
            <article class="premium-card reveal rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">{{ $job->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $job->department }} | {{ $job->location }}</p>
                    </div>
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ $job->employment_type }}</span>
                </div>

                <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                    <span class="rounded-lg bg-slate-100 px-2 py-1">Openings: {{ $job->openings }}</span>
                    @if($job->experience_level)
                        <span class="rounded-lg bg-slate-100 px-2 py-1">Experience: {{ $job->experience_level }}</span>
                    @endif
                    @if($job->salary_range)
                        <span class="rounded-lg bg-slate-100 px-2 py-1">Salary: {{ $job->salary_range }}</span>
                    @endif
                </div>

                <p class="mt-3 text-sm leading-6 text-slate-700">{{ $job->description }}</p>

                @if($job->requirements)
                    <p class="mt-3 text-sm text-slate-600"><span class="font-semibold text-slate-800">Requirements:</span> {{ $job->requirements }}</p>
                @endif
                @if($job->perks)
                    <p class="mt-2 text-sm text-slate-600"><span class="font-semibold text-slate-800">Perks:</span> {{ $job->perks }}</p>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">No openings right now. Please check back soon.</div>
        @endforelse
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 md:p-6">
        <h2 class="display-font text-2xl font-bold text-slate-900">Apply Now</h2>
        <p class="mt-1 text-sm text-slate-600">Submit your profile for the role that matches your skills.</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Please correct the highlighted details:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data" class="mt-4 grid gap-3">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Select Role</label>
                <select name="career_job_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" required>
                    <option value="">Choose open position</option>
                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}" @selected(old('career_job_id') == $job->id)>{{ $job->title }} - {{ $job->location }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <input name="full_name" value="{{ old('full_name') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Full name" required>
                <input name="email" type="email" value="{{ old('email') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Email" required>
                <input name="phone" value="{{ old('phone') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Phone" required>
                <input name="city" value="{{ old('city') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="City">
                <input name="experience_years" type="number" min="0" step="0.5" value="{{ old('experience_years') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Experience (years)">
                <input name="current_company" value="{{ old('current_company') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Current company">
            </div>

            <input name="resume_link" type="url" value="{{ old('resume_link') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Resume link (Drive/LinkedIn/Portfolio)">
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Or Upload Resume (PDF/DOC, max 5MB)</label>
                <input name="resume_file" type="file" accept=".pdf,.doc,.docx" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <textarea name="cover_letter" rows="5" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Tell us why this role is a fit for you." required>{{ old('cover_letter') }}</textarea>

            <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Submit Application</button>
        </form>
    </div>
</section>

<section class="mt-10 rounded-3xl bg-gradient-to-br from-slate-900 via-primary-950 to-slate-900 p-7 text-white">
    <h3 class="display-font text-2xl font-bold">Why Join AGC Xpress?</h3>
    <div class="mt-4 grid gap-3 text-sm text-slate-200 md:grid-cols-3">
        <p class="rounded-xl border border-white/10 bg-white/5 p-4">Own large-scale operations across routes, hubs, and modern logistics technology.</p>
        <p class="rounded-xl border border-white/10 bg-white/5 p-4">Work with leaders focused on execution discipline, customer outcomes, and growth.</p>
        <p class="rounded-xl border border-white/10 bg-white/5 p-4">Get exposure to high-impact roles in one of the fastest moving logistics teams.</p>
    </div>
</section>
</div>
@endsection
