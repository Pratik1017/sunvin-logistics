@props(['status'])

@php
$map = [
    'booked' => 'bg-blue-100 text-blue-700',
    'pickup_scheduled' => 'bg-indigo-100 text-indigo-700',
    'picked_up' => 'bg-blue-100 text-blue-800',
    'at_origin_hub' => 'bg-slate-100 text-slate-700',
    'in_transit' => 'bg-red-100 text-red-700',
    'at_regional_hub' => 'bg-indigo-100 text-indigo-700',
    'at_destination_hub' => 'bg-blue-100 text-blue-700',
    'out_for_delivery' => 'bg-red-100 text-red-700',
    'delivery_exception' => 'bg-amber-100 text-amber-800',
    'redelivery_requested' => 'bg-sky-100 text-sky-800',
    'customer_dispute' => 'bg-rose-100 text-rose-800',
    'failed_delivery' => 'bg-amber-100 text-amber-800',
    'returned_to_origin' => 'bg-orange-100 text-orange-800',
    'delivered' => 'bg-blue-100 text-blue-700',
    'pending' => 'bg-slate-100 text-slate-700',
    'paid' => 'bg-blue-100 text-blue-700',
];

$class = $map[$status] ?? 'bg-slate-100 text-slate-700';
@endphp

<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $class }}">
    {{ str_replace('_', ' ', strtoupper($status)) }}
</span>
