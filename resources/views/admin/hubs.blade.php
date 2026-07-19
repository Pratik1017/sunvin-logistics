@extends('layouts.admin')
@section('title', 'Hub Management | AGC Xpress')
@section('page_title', 'Hub Management')
@section('page_subtitle', 'Manage logistics hub network')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500/10 to-teal-500/5 flex items-center justify-center"><i class="fas fa-map-pin text-teal-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Hubs</h3><p class="text-xs text-slate-400">{{ $hubs->total() }} total records</p></div>
    </div>
    <a href="{{ route('admin.hubs.create') }}" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add Hub</a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Hub Name</th><th>City Code</th><th>City</th><th>State</th><th>Contact</th><th class="text-right">Actions</th></tr></thead>
      <tbody>
        @forelse($hubs as $hub)
          <tr>
            <td class="font-semibold text-slate-800">{{ $hub->name }}</td>
            <td><span class="font-mono font-bold text-xs bg-primary-50 text-primary-700 px-2 py-1 rounded">{{ $hub->city_code }}</span></td>
            <td>{{ $hub->city }}</td>
            <td>{{ $hub->state }}</td>
            <td>{{ $hub->contact_number ?? '-' }}</td>
            <td>
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.hubs.edit', $hub) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-pen"></i> Edit</a>
                <form method="POST" action="{{ route('admin.hubs.destroy', $hub) }}" onsubmit="return confirm('Delete this hub?')">@csrf @method('DELETE')<button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-trash"></i></button></form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-12"><i class="fas fa-map-marker-alt text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No hubs found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($hubs->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $hubs->links() }}</div>@endif
</div>
@endsection
