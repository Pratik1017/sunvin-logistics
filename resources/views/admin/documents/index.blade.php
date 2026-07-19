@extends('layouts.admin')
@section('title', 'Document Center | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">Document Center</h1>
        <p class="mt-1 text-sm text-slate-500">Generate premium quotation and colorful letterhead notice PDFs.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold">Back to Dashboard</a>
</div>

@if($errors->has('pdf'))
    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
        {{ $errors->first('pdf') }}
    </div>
@endif

@if(session('generated_documents'))
    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
        <p class="font-semibold">Document generated successfully.</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach(session('generated_documents') as $doc)
                <a href="{{ $doc['route'] }}" class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white">Download {{ $doc['label'] }}</a>
            @endforeach
        </div>
    </div>
@endif

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <section class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Generate Cargo Quotation</h2>
        <form method="POST" action="{{ route('admin.documents.quotation.generate') }}" class="mt-4 grid gap-3 md:grid-cols-2">
            @csrf
            <input name="quote_number" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Quote Number (optional)">
            <input name="valid_until" type="date" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>

            <input name="company_name" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Client Company" required>
            <input name="attention_name" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Attention Person" required>
            <input name="client_email" type="email" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Client Email">
            <input name="client_phone" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Client Phone">

            <input name="service_type" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Service Type" required>
            <input name="cargo_type" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Cargo Type" required>
            <input name="origin" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Origin" required>
            <input name="destination" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Destination" required>

            <input name="estimated_weight_kg" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Estimated Weight (kg)" required>
            <input name="estimated_volume_cft" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Estimated Volume (cft)">
            <input name="monthly_volume" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Monthly Volume (optional)">
            <input name="transit_commitment" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Transit Commitment">

            <input name="base_freight" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Base Freight" required>
            <input name="fuel_surcharge" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Fuel Surcharge">
            <input name="handling_charges" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Handling Charges">
            <input name="other_charges" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Other Charges">
            <input name="discount_amount" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Discount Amount">
            <input name="gst_percent" type="number" step="0.01" min="0" max="28" value="18" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="GST %">

            <input name="payment_terms" class="rounded-xl border border-slate-300 px-3 py-2 text-sm md:col-span-2" placeholder="Payment Terms">
            <textarea name="notes" class="rounded-xl border border-slate-300 px-3 py-2 text-sm md:col-span-2" rows="3" placeholder="Additional commercial notes"></textarea>

            <div class="md:col-span-2">
                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Include Features</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach($featureCatalog as $feature)
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-700">
                            <input type="checkbox" name="features[]" value="{{ $feature }}">
                            <span>{{ $feature }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition md:col-span-2">Generate Quotation</button>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Generate Notice on Company Letterhead</h2>
        <form method="POST" action="{{ route('admin.documents.notice.generate') }}" class="mt-4 grid gap-3 md:grid-cols-2">
            @csrf
            <input name="notice_number" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Notice Number (optional)">
            <select name="priority" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>
                <option value="Normal">Normal</option>
                <option value="Important">Important</option>
                <option value="Urgent">Urgent</option>
            </select>

            <input name="title" class="rounded-xl border border-slate-300 px-3 py-2 text-sm md:col-span-2" placeholder="Notice Title" required>
            <input name="notice_to" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Notice To" required>
            <input name="department" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Department">
            <input name="effective_date" type="date" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>
            <input name="reference" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Reference (optional)">

            <textarea name="body" class="rounded-xl border border-slate-300 px-3 py-2 text-sm md:col-span-2" rows="7" placeholder="Full notice content" required></textarea>
            <textarea name="key_points" class="rounded-xl border border-slate-300 px-3 py-2 text-sm md:col-span-2" rows="4" placeholder="Key points (one point per line)"></textarea>

            <input name="signatory_name" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Signatory Name" required>
            <input name="signatory_designation" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Signatory Designation" required>
            <input name="copy_to" class="rounded-xl border border-slate-300 px-3 py-2 text-sm md:col-span-2" placeholder="Copy To (optional)">

            <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition md:col-span-2">Generate Letterhead Notice</button>
        </form>
    </section>
</div>
</div>
@endsection
