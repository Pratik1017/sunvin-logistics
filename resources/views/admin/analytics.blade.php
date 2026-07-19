@extends('layouts.admin')
@section('title', 'Analytics | AGC Xpress')
@section('page_title', 'Advanced Analytics')
@section('page_subtitle', 'Revenue trends & business intelligence')

@section('page_styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-2">
  <div class="admin-card lg:col-span-2">
    <div class="admin-card-header">
      <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-chart-line text-primary-500 mr-2"></i>Revenue Forecast</h3>
    </div>
    <div class="admin-card-body">
      <p class="text-sm text-slate-500 mb-4">Weekly revenue trend analysis with projections.</p>
      <div class="h-80"><canvas id="analyticsChart"></canvas></div>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-body text-center py-10">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-blue-500/10 to-blue-500/5 flex items-center justify-center mb-4"><i class="fas fa-users text-blue-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Cohort Analysis</h3>
      <p class="mt-2 text-sm text-slate-500">Customer retention & delivery frequency by cohort.</p>
      <span class="inline-block mt-4 text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Coming Soon</span>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-body text-center py-10">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-purple-500/10 to-purple-500/5 flex items-center justify-center mb-4"><i class="fas fa-map text-purple-500 text-xl"></i></div>
      <h3 class="font-bold text-slate-800">Lane-Level SLA</h3>
      <p class="mt-2 text-sm text-slate-500">Service level monitoring by route and hub pair.</p>
      <span class="inline-block mt-4 text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Coming Soon</span>
    </div>
  </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', function () {
  const checkChart = setInterval(function() {
    if (typeof Chart !== 'undefined') {
      clearInterval(checkChart);
      window.renderRevenueChart('analyticsChart', ['W1', 'W2', 'W3', 'W4'], [110000, 125000, 132000, 145000]);
    }
  }, 100);
});
</script>
@endsection
