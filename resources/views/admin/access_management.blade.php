@extends('layouts.admin')
@section('title', 'Access Management | AGC Xpress')
@section('page_title', 'Access Management')
@section('page_subtitle', 'Role provisioning & access control')

@section('content')
@if(session('created_credentials'))
  @php($cred = session('created_credentials'))
  <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-key text-emerald-600"></i>
      </div>
      <div>
        <p class="font-bold text-emerald-800">{{ $cred['label'] ?? 'Login' }} Created Successfully</p>
        <div class="mt-2 grid gap-1 text-sm text-emerald-700">
          <p>Name: <strong>{{ $cred['name'] ?? '-' }}</strong></p>
          <p>Email: <strong>{{ $cred['email'] ?? '-' }}</strong></p>
          <p>Temporary Password: <strong class="bg-emerald-100 px-2 py-0.5 rounded font-mono">{{ $cred['password'] ?? '-' }}</strong></p>
        </div>
      </div>
    </div>
  </div>
@endif

<div class="grid gap-6 lg:grid-cols-3">
  @if(auth()->user()->hasPermission('manage_drivers'))
  <div class="admin-card">
    <div class="admin-card-header bg-slate-50"><h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-steering-wheel text-primary-500 mr-2"></i>Create Driver</h3></div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.access_management.driver.store') }}" class="space-y-4">
        @csrf
        <div><input name="name" class="admin-input" placeholder="Driver Name" required></div>
        <div><input name="email" type="email" class="admin-input" placeholder="Driver Email" required></div>
        <div><input name="phone" class="admin-input" placeholder="Phone" required></div>
        <div><input name="employee_code" class="admin-input" placeholder="Employee Code" required></div>
        <div><input name="license_number" class="admin-input" placeholder="License Number" required></div>
        <div><input name="license_expiry" type="date" class="admin-input" required></div>
        <div><input name="vehicle_type" class="admin-input" placeholder="Vehicle Type (optional)"></div>
        <div><input name="rating" type="number" step="0.01" min="1" max="5" value="5" class="admin-input" placeholder="Rating"></div>
        <div><input name="password" class="admin-input" placeholder="Password (optional, auto-generated)"></div>
        <button class="admin-btn admin-btn-primary w-full justify-center"><i class="fas fa-plus"></i> Create Driver</button>
      </form>
    </div>
  </div>
  @endif

  @if(auth()->user()->hasPermission('manage_warehouses'))
  <div class="admin-card">
    <div class="admin-card-header bg-slate-50"><h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-boxes text-amber-500 mr-2"></i>Create Warehouse Login</h3></div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.access_management.warehouse_login.store') }}" class="space-y-4">
        @csrf
        <div><input name="name" class="admin-input" placeholder="Warehouse Login Name" required></div>
        <div><input name="email" type="email" class="admin-input" placeholder="Warehouse Login Email" required></div>
        <div><input name="phone" class="admin-input" placeholder="Phone" required></div>
        <div><input name="password" class="admin-input" placeholder="Password (optional, auto-generated)"></div>
        <button class="admin-btn admin-btn-primary w-full justify-center" style="background: linear-gradient(135deg, #f59e0b, #d97706);"><i class="fas fa-plus"></i> Create Warehouse Login</button>
      </form>
    </div>
  </div>
  @endif

  @if(auth()->user()->role === 'super_admin')
  <div class="admin-card">
    <div class="admin-card-header bg-slate-50"><h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-user-tie text-indigo-500 mr-2"></i>Create Operations Manager</h3></div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.access_management.operations_manager.store') }}" class="space-y-4">
        @csrf
        <div><input name="name" class="admin-input" placeholder="Manager Name" required></div>
        <div><input name="email" type="email" class="admin-input" placeholder="Manager Email" required></div>
        <div><input name="phone" class="admin-input" placeholder="Phone" required></div>
        <div><input name="password" class="admin-input" placeholder="Password (optional, auto-generated)"></div>
        <button class="admin-btn admin-btn-primary w-full justify-center" style="background: linear-gradient(135deg, #6366f1, #4f46e5);"><i class="fas fa-plus"></i> Create Manager</button>
      </form>
    </div>
  </div>
  @endif
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
  <div class="admin-card">
    <div class="admin-card-header"><h3 class="font-bold text-slate-800 text-sm">Recent Drivers</h3></div>
    <div class="admin-card-body">
      <ul class="space-y-2">
        @forelse($drivers as $driver)
          <li class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50 px-3 py-2 text-sm">
            <span class="font-semibold text-slate-700">{{ $driver->user?->name }}</span>
            <span class="text-xs text-slate-500">{{ $driver->user?->email }}</span>
          </li>
        @empty
          <li class="text-slate-400 text-sm text-center py-4">No drivers yet.</li>
        @endforelse
      </ul>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-header"><h3 class="font-bold text-slate-800 text-sm">Recent Warehouse Logins</h3></div>
    <div class="admin-card-body">
      <ul class="space-y-2">
        @forelse($warehouseLogins as $user)
          <li class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50 px-3 py-2 text-sm">
            <span class="font-semibold text-slate-700">{{ $user->name }}</span>
            <span class="text-xs text-slate-500">{{ $user->email }}</span>
          </li>
        @empty
          <li class="text-slate-400 text-sm text-center py-4">No warehouse logins yet.</li>
        @endforelse
      </ul>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-header"><h3 class="font-bold text-slate-800 text-sm">Recent Operations Managers</h3></div>
    <div class="admin-card-body">
      <ul class="space-y-2">
        @forelse($operationsManagers as $user)
          <li class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50 px-3 py-2 text-sm">
            <span class="font-semibold text-slate-700">{{ $user->name }}</span>
            <span class="text-xs text-slate-500">{{ $user->email }}</span>
          </li>
        @empty
          <li class="text-slate-400 text-sm text-center py-4">No operations managers yet.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection
