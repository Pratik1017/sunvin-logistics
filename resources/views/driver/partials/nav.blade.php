@php
    $driverTabs = [
        'driver.dashboard' => 'Overview',
        'driver.assignments' => 'Assignments',
        'driver.status_page' => 'Status Updates',
        'driver.exceptions_page' => 'Exceptions',
        'driver.proofs_page' => 'Proof Uploads',
    ];
@endphp

<div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
    @foreach($driverTabs as $routeName => $label)
        <a
            href="{{ route($routeName) }}"
            class="premium-card rounded-xl p-4 text-sm font-semibold {{ request()->routeIs($routeName) ? 'ring-2 ring-orange-400' : '' }}"
        >
            {{ $label }}
        </a>
    @endforeach
</div>
