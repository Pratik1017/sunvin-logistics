<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Models\Document;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    /**
     * Show public worker registration form.
     */
    public function publicCreate()
    {
        $vehicleTypes = ['Bike', 'Scooter', 'Cycle', 'Auto', 'Car'];
        return view('workers.register', compact('vehicleTypes'));
    }

    /**
     * Store public worker registration.
     */
    public function publicStore(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:workers|max:20',
            'email' => 'required|email|unique:workers',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'aadhar_number' => 'required|string|unique:workers|max:20',
            'driving_license_number' => 'required|string|unique:workers|max:30',
            'vehicle_type' => 'required|in:Bike,Scooter,Cycle,Auto,Car',
            'vehicle_number' => 'required|string|unique:workers|max:20',
            'joining_date' => 'required|date',
        ]);

        $validated['status'] = 'Pending Verification';
        $validated['assigned_hub'] = null;
        $validated['assigned_area'] = null;

        Worker::create($validated);

        return redirect()->route('workers.register')
            ->with('success', 'Registration submitted successfully. Our team will verify your profile shortly.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Worker::query();

        // Search by name
        if ($request->filled('name')) {
            $query->where('full_name', 'like', '%' . $request->name . '%');
        }

        // Search by phone number
        if ($request->filled('phone')) {
            $query->where('phone_number', 'like', '%' . $request->phone . '%');
        }

        // Filter by hub/area
        if ($request->filled('hub')) {
            $query->where('assigned_hub', $request->hub);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $workers = $query->paginate(15);
        $statuses = ['Pending Verification', 'Approved', 'Rejected', 'Active', 'Inactive'];
        $hubs = Worker::distinct()->pluck('assigned_hub')->filter();

        return view('admin.workers.index', compact('workers', 'statuses', 'hubs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicleTypes = ['Bike', 'Scooter', 'Cycle', 'Auto', 'Car'];
        $statuses = ['Pending Verification', 'Approved', 'Rejected', 'Active', 'Inactive'];
        return view('admin.workers.create', compact('vehicleTypes', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:workers|max:20',
            'email' => 'required|email|unique:workers',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'aadhar_number' => 'required|string|unique:workers|max:20',
            'driving_license_number' => 'required|string|unique:workers|max:30',
            'vehicle_type' => 'required|in:Bike,Scooter,Cycle,Auto,Car',
            'vehicle_number' => 'required|string|unique:workers|max:20',
            'joining_date' => 'required|date',
            'assigned_hub' => 'nullable|string|max:100',
            'assigned_area' => 'nullable|string|max:100',
            'status' => 'required|in:Pending Verification,Approved,Rejected,Active,Inactive',
        ]);

        $worker = Worker::create($validated);

        return redirect()->route('admin.workers.show', $worker)->with('success', 'Worker registered successfully! Please upload documents.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Worker $worker)
    {
        $worker->load('documents');
        $documentTypes = ['Aadhar Card', 'Driving License', 'Vehicle RC', 'Profile Photo'];
        return view('admin.workers.show', compact('worker', 'documentTypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Worker $worker)
    {
        $vehicleTypes = ['Bike', 'Scooter', 'Cycle', 'Auto', 'Car'];
        $statuses = ['Pending Verification', 'Approved', 'Rejected', 'Active', 'Inactive'];
        return view('admin.workers.edit', compact('worker', 'vehicleTypes', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:workers,phone_number,' . $worker->id,
            'email' => 'required|email|unique:workers,email,' . $worker->id,
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'aadhar_number' => 'required|string|max:20|unique:workers,aadhar_number,' . $worker->id,
            'driving_license_number' => 'required|string|max:30|unique:workers,driving_license_number,' . $worker->id,
            'vehicle_type' => 'required|in:Bike,Scooter,Cycle,Auto,Car',
            'vehicle_number' => 'required|string|max:20|unique:workers,vehicle_number,' . $worker->id,
            'joining_date' => 'required|date',
            'assigned_hub' => 'nullable|string|max:100',
            'assigned_area' => 'nullable|string|max:100',
            'status' => 'required|in:Pending Verification,Approved,Rejected,Active,Inactive',
        ]);

        if ($validated['status'] === 'Approved' && $worker->status !== 'Approved') {
            $validated['verified_by'] = auth()->id();
            $validated['verified_at'] = now();
        }

        $worker->update($validated);

        return redirect()->route('admin.workers.show', $worker)->with('success', 'Worker details updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Worker $worker)
    {
        $worker->documents()->delete();
        $worker->delete();

        return redirect()->route('admin.workers.index')->with('success', 'Worker deleted successfully!');
    }

    /**
     * Approve a worker
     */
    public function approve(Worker $worker)
    {
        $worker->update([
            'status' => 'Active',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.workers.show', $worker)->with('success', 'Worker approved successfully!');
    }

    /**
     * Reject a worker
     */
    public function reject(Request $request, Worker $worker)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $worker->update([
            'status' => 'Rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('admin.workers.show', $worker)->with('success', 'Worker rejected successfully!');
    }

    /**
     * Toggle worker active/inactive status
     */
    public function toggleStatus(Worker $worker)
    {
        $newStatus = $worker->status === 'Active' ? 'Inactive' : 'Active';
        $worker->update(['status' => $newStatus]);

        return redirect()->route('admin.workers.show', $worker)->with('success', 'Worker status updated successfully!');
    }
}
