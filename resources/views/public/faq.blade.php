@extends('layouts.app')
@section('title', 'FAQ | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<section class="reveal rounded-3xl border border-slate-200 bg-white/85 p-7">
    <span class="section-label">FAQ</span>
    <h1 class="display-font mt-4 text-4xl font-bold text-slate-900">Frequently Asked Questions</h1>
    <p class="mt-2 text-sm text-slate-600">Quick answers for tracking, billing, operations, and service coverage.</p>
</section>

<div class="mt-8 grid gap-4 md:grid-cols-2">
    <article class="faq-item reveal" data-faq-item>
        <button class="faq-trigger" data-faq-trigger>How can I track my shipment?<span class="faq-icon">+</span></button>
        <div class="faq-panel">Use your AGC tracking ID in the Tracking page to view live status milestones.</div>
    </article>
    <article class="faq-item reveal" data-faq-item>
        <button class="faq-trigger" data-faq-trigger>Do you support interstate cargo?<span class="faq-icon">+</span></button>
        <div class="faq-panel">Yes. We operate intercity and interstate cargo lanes with hub-level controls.</div>
    </article>
    <article class="faq-item reveal" data-faq-item>
        <button class="faq-trigger" data-faq-trigger>Can I get business billing and GST invoices?<span class="faq-icon">+</span></button>
        <div class="faq-panel">Yes. Our client portal supports invoice downloads and payment records.</div>
    </article>
    <article class="faq-item reveal" data-faq-item>
        <button class="faq-trigger" data-faq-trigger>Do you provide warehousing?<span class="faq-icon">+</span></button>
        <div class="faq-panel">Yes. Managed warehouses are part of AGC Xpress operations.</div>
    </article>
    <article class="faq-item reveal" data-faq-item>
        <button class="faq-trigger" data-faq-trigger>How quickly does support respond?<span class="faq-icon">+</span></button>
        <div class="faq-panel">Standard response within 2 business hours, with 24x7 escalation support for critical shipments.</div>
    </article>
    <article class="faq-item reveal" data-faq-item>
        <button class="faq-trigger" data-faq-trigger>Can AGC handle high shipment volume?<span class="faq-icon">+</span></button>
        <div class="faq-panel">Yes. Our hub and service center model is designed for scalable, high-volume cargo flows.</div>
    </article>
</div>

<section class="mt-10 reveal story-panel p-8">
    <h2 class="display-font text-3xl font-bold">Still Have Questions?</h2>
    <p class="mt-2 text-slate-100">Share your requirement and our team will help you with the right service plan.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('contact') }}" class="btn-primary">Contact Support</a>
        <a href="{{ route('quote') }}" class="btn-ghost">Request Quote</a>
    </div>
</section>
</div>
@endsection
