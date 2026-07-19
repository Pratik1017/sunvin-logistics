@extends('layouts.admin')
@section('title', 'Reports | AGC Xpress')
@section('page_title', 'Operational Reports')
@section('page_subtitle', 'Business intelligence & performance metrics')

@section('content')
<div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
  <div class="admin-card hover:shadow-lg transition-shadow">
    <div class="admin-card-body text-center py-8">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-amber-500/10 to-amber-500/5 flex items-center justify-center mb-4"><i class="fas fa-clock text-amber-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Delay Analysis</h3>
      <p class="mt-2 text-sm text-slate-500">Root-cause drilldowns by lane, hub, and handoff stage.</p>
      <span class="inline-block mt-4 text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Coming Soon</span>
    </div>
  </div>
  <div class="admin-card hover:shadow-lg transition-shadow">
    <div class="admin-card-body text-center py-8">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-blue-500/10 to-blue-500/5 flex items-center justify-center mb-4"><i class="fas fa-tachometer-alt text-blue-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Driver Performance</h3>
      <p class="mt-2 text-sm text-slate-500">On-time ratio, failed attempts, and proof quality trends.</p>
      <span class="inline-block mt-4 text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Coming Soon</span>
    </div>
  </div>
  <div class="admin-card hover:shadow-lg transition-shadow">
    <div class="admin-card-body text-center py-8">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-emerald-500/10 to-emerald-500/5 flex items-center justify-center mb-4"><i class="fas fa-network-wired text-emerald-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Hub Performance</h3>
      <p class="mt-2 text-sm text-slate-500">Throughput, dwell time, and sorting efficiency metrics.</p>
      <span class="inline-block mt-4 text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Coming Soon</span>
    </div>
  </div>
  <div class="admin-card hover:shadow-lg transition-shadow">
    <div class="admin-card-body text-center py-8">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-purple-500/10 to-purple-500/5 flex items-center justify-center mb-4"><i class="fas fa-file-export text-purple-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Export Center</h3>
      <p class="mt-2 text-sm text-slate-500">Download CSV/PDF reports from the dashboard queues.</p>
      <a href="{{ route('admin.dashboard') }}" class="inline-block mt-4 admin-btn admin-btn-primary admin-btn-sm">Go to Dashboard</a>
    </div>
  </div>
  <div class="admin-card hover:shadow-lg transition-shadow">
    <div class="admin-card-body text-center py-8">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-red-500/10 to-red-500/5 flex items-center justify-center mb-4"><i class="fas fa-shield-alt text-red-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">SLA Compliance</h3>
      <p class="mt-2 text-sm text-slate-500">Monitor service level agreement adherence across all lanes.</p>
      <span class="inline-block mt-4 text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Coming Soon</span>
    </div>
  </div>
  <div class="admin-card hover:shadow-lg transition-shadow">
    <div class="admin-card-body text-center py-8">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-indigo-500/10 to-indigo-500/5 flex items-center justify-center mb-4"><i class="fas fa-chart-bar text-indigo-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Revenue Reports</h3>
      <p class="mt-2 text-sm text-slate-500">Monthly revenue breakdown by service type and customer segment.</p>
      <a href="{{ route('admin.analytics') }}" class="inline-block mt-4 admin-btn admin-btn-primary admin-btn-sm">View Analytics</a>
    </div>
  </div>
</div>
@endsection
