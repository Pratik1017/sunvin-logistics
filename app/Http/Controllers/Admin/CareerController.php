<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CareerController extends Controller
{
    public function index()
    {
        $jobs = CareerJob::withCount('applications')->latest()->paginate(10, ['*'], 'jobs_page');

        $applications = CareerApplication::with(['job', 'responder'])
            ->latest()
            ->paginate(12, ['*'], 'applications_page');

        return view('admin.careers.index', compact('jobs', 'applications'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'department' => 'required|string|max:120',
            'location' => 'required|string|max:160',
            'employment_type' => 'required|string|max:40',
            'experience_level' => 'nullable|string|max:80',
            'openings' => 'required|integer|min:1|max:999',
            'salary_range' => 'nullable|string|max:120',
            'description' => 'required|string|max:4000',
            'requirements' => 'nullable|string|max:4000',
            'perks' => 'nullable|string|max:4000',
            'is_active' => 'nullable|boolean',
        ]);

        CareerJob::create([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'posted_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.careers.index')->with('success', 'Job posted successfully.');
    }

    public function edit(CareerJob $career)
    {
        return view('admin.careers.edit', ['job' => $career]);
    }

    public function update(Request $request, CareerJob $career)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'department' => 'required|string|max:120',
            'location' => 'required|string|max:160',
            'employment_type' => 'required|string|max:40',
            'experience_level' => 'nullable|string|max:80',
            'openings' => 'required|integer|min:1|max:999',
            'salary_range' => 'nullable|string|max:120',
            'description' => 'required|string|max:4000',
            'requirements' => 'nullable|string|max:4000',
            'perks' => 'nullable|string|max:4000',
            'is_active' => 'nullable|boolean',
        ]);

        $career->update([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return redirect()->route('admin.careers.index')->with('success', 'Job updated successfully.');
    }

    public function updateApplication(Request $request, CareerApplication $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,shortlisted,interview_scheduled,selected,rejected,on_hold',
            'admin_reply' => 'nullable|string|max:3000',
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'] ?? null,
            'replied_at' => now(),
            'replied_by' => $request->user()->id,
        ]);

        $application->loadMissing('job');
        $statusLabel = str_replace('_', ' ', ucfirst((string) $validated['status']));
        $replyText = trim((string) ($validated['admin_reply'] ?? ''));

        try {
            Mail::raw(
                "Hello {$application->full_name},\n\n"
                . "Your application for {$application->job?->title} has been updated.\n"
                . "Current status: {$statusLabel}.\n\n"
                . ($replyText !== '' ? "Message from hiring team:\n{$replyText}\n\n" : '')
                . "Thanks,\nAGC Xpress Hiring Team",
                function ($message) use ($application): void {
                    $message->to($application->email)
                        ->subject('AGC Xpress Career Application Update');
                }
            );
        } catch (Throwable) {
            // Do not block admin updates if mail transport is unavailable.
        }

        return back()->with('success', 'Applicant status/reply updated.');
    }

    public function destroy(Request $request, CareerJob $career)
    {
        $applicationCount = $career->applications()->count();

        if ($applicationCount > 0 && !$request->boolean('force_delete')) {
            return back()->with('error', 'Cannot delete this job because applications exist. Use Force Delete if you want to delete job and all related applications.');
        }

        $career->delete();

        return back()->with('success', 'Job deleted successfully.');
    }

    public function destroyApplication(CareerApplication $application)
    {
        $application->delete();

        return back()->with('success', 'Job application deleted successfully.');
    }
}
