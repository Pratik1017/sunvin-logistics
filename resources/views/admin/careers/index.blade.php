@extends('layouts.admin')
@section('title', 'Careers Admin | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="display-font text-3xl font-bold text-slate-900">Careers Management</h1>
        <p class="mt-1 text-sm text-slate-600">Post openings, review applications, and send replies to candidates.</p>
    </div>
    <a href="{{ route('admin.careers.create') }}" class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Post New Job</a>
</div>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">Active Job Listings</h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $jobs->total() }} total</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-3 py-3">Role</th>
                    <th class="px-3 py-3">Department</th>
                    <th class="px-3 py-3">Location</th>
                    <th class="px-3 py-3">Type</th>
                    <th class="px-3 py-3">Openings</th>
                    <th class="px-3 py-3">Applications</th>
                    <th class="px-3 py-3">Status</th>
                    <th class="px-3 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-3 font-semibold text-slate-900">{{ $job->title }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $job->department }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $job->location }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $job->employment_type }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $job->openings }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $job->applications_count }}</td>
                        <td class="px-3 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $job->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $job->is_active ? 'Active' : 'Hidden' }}</span>
                        </td>
                        <td class="px-3 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.careers.edit', $job) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">Edit</a>
                                <form method="POST" action="{{ route('admin.careers.destroy', $job) }}" onsubmit="return confirm('Delete this job? If applications exist, deletion is blocked unless Force Delete is used.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">Delete</button>
                                </form>
                                <form method="POST" action="{{ route('admin.careers.destroy', $job) }}" onsubmit="return confirm('Force delete this job and all applications? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="force_delete" value="1">
                                    <button class="rounded-lg border border-rose-300 bg-rose-100 px-3 py-1.5 text-xs font-semibold text-rose-800">Force Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-3 py-8 text-center text-sm text-slate-500">No jobs posted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $jobs->withQueryString()->links() }}</div>
</section>

<section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">Candidate Applications</h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $applications->total() }} received</span>
    </div>

    <div class="grid gap-4">
        @forelse($applications as $application)
            <article class="rounded-xl border border-slate-200 p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $application->full_name }}</h3>
                        <p class="text-sm text-slate-600">Applied for {{ $application->job->title ?? 'Unknown Role' }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-700">{{ str_replace('_', ' ', ucfirst($application->status)) }}</span>
                        <form method="POST" action="{{ route('admin.careers.applications.destroy', $application) }}" onsubmit="return confirm('Delete this application permanently?');">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700">Delete</button>
                        </form>
                    </div>
                </div>

                <div class="mt-3 grid gap-2 text-sm text-slate-700 md:grid-cols-3">
                    <p><span class="font-semibold">Email:</span> {{ $application->email }}</p>
                    <p><span class="font-semibold">Phone:</span> {{ $application->phone }}</p>
                    <p><span class="font-semibold">City:</span> {{ $application->city ?: 'N/A' }}</p>
                    <p><span class="font-semibold">Experience:</span> {{ $application->experience_years !== null ? $application->experience_years . ' yrs' : 'N/A' }}</p>
                    <p><span class="font-semibold">Current Company:</span> {{ $application->current_company ?: 'N/A' }}</p>
                    <p>
                        <span class="font-semibold">Resume:</span>
                        @if($application->resume_link)
                            <a href="{{ $application->resume_link }}" target="_blank" class="text-blue-700 underline">Open</a>
                        @elseif($application->resume_path)
                            <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank" class="text-blue-700 underline">Download File</a>
                        @else
                            N/A
                        @endif
                    </p>
                </div>

                <div class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                    <p class="font-semibold text-slate-900">Cover Letter</p>
                    <p class="mt-1 whitespace-pre-line">{{ $application->cover_letter }}</p>
                </div>

                <form method="POST" action="{{ route('admin.careers.applications.update', $application) }}" class="mt-4 grid gap-3 rounded-xl border border-slate-200 p-3 md:grid-cols-3">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach(['new', 'shortlisted', 'interview_scheduled', 'selected', 'rejected', 'on_hold'] as $status)
                                <option value="{{ $status }}" @selected($application->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Reply To Candidate</label>
                        <textarea name="admin_reply" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Share next steps or feedback...">{{ $application->admin_reply }}</textarea>
                    </div>
                    <div class="md:col-span-3 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-slate-500">
                            @if($application->replied_at)
                                Last update {{ $application->replied_at->diffForHumans() }} by {{ $application->responder->name ?? 'System' }}
                            @else
                                No response sent yet.
                            @endif
                        </p>
                        <button class="rounded-lg bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Save Response</button>
                    </div>
                </form>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">No applications yet. Once candidates apply, they will appear here.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $applications->withQueryString()->links() }}</div>
</section>
</div>
@endsection
