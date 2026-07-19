@extends('layouts.app')
@section('title', 'Profile | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold">Profile</h1>
    <dl class="mt-4 space-y-2 text-sm">
        <div class="flex justify-between border-b border-slate-100 py-2"><dt class="text-slate-500">Name</dt><dd>{{ $user->name }}</dd></div>
        <div class="flex justify-between border-b border-slate-100 py-2"><dt class="text-slate-500">Email</dt><dd>{{ $user->email }}</dd></div>
        <div class="flex justify-between border-b border-slate-100 py-2"><dt class="text-slate-500">Role</dt><dd>{{ strtoupper($user->role) }}</dd></div>
    </dl>
</div>
</div>
@endsection
