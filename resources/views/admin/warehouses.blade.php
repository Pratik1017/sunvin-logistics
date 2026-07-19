@extends('layouts.admin')
@section('title', 'Warehouse Management | AGC Xpress')
@section('page_title', 'Warehouse Management')
@section('page_subtitle', 'Storage facility operations')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500/10 to-amber-500/5 flex items-center justify-center"><i class="fas fa-warehouse text-amber-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Warehouses</h3><p class="text-xs text-slate-400">{{ $warehouses->total() }} total records</p></div>
    </div>
    <a href="{{ route('admin.warehouses.create') }}" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add Warehouse</a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Name</th><th>Code</th><th>Hub</th><th>Capacity</th><th>Current Load</th><th>Utilization</th><th class="text-right">Actions</th></tr></thead>
      <tbody>
        @forelse($warehouses as $warehouse)
          @php($utilization = $warehouse->capacity > 0 ? round(($warehouse->current_load / $warehouse->capacity) * 100) : 0)
          <tr>
            <td class="font-semibold text-slate-800">{{ $warehouse->name }}</td>
            <td><span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded">{{ $warehouse->code }}</span></td>
            <td>{{ $warehouse->hub?->name ?? '-' }}</td>
            <td>{{ number_format($warehouse->capacity) }}</td>
            <td>{{ number_format($warehouse->current_load) }}</td>
            <td>
              <div class="flex items-center gap-2">
                <div class="w-20 h-2 bg-slate-100 rounded-full overflow-hidden">
                  <div class="h-full rounded-full {{ $utilization > 90 ? 'bg-red-500' : ($utilization > 70 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $utilization }}%"></div>
                </div>
                <span class="text-xs font-semibold {{ $utilization > 90 ? 'text-red-600' : ($utilization > 70 ? 'text-amber-600' : 'text-emerald-600') }}">{{ $utilization }}%</span>
              </div>
            </td>
            <td>
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.warehouses.edit', $warehouse) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-pen"></i> Edit</a>
                <form method="POST" action="{{ route('admin.warehouses.destroy', $warehouse) }}" onsubmit="return confirm('Delete this warehouse?')">@csrf @method('DELETE')<button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-trash"></i></button></form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-12"><i class="fas fa-warehouse text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No warehouses found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($warehouses->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $warehouses->links() }}</div>@endif
</div>
@endsection
