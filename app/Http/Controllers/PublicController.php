<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use App\Models\QuoteRequest;
use App\Repositories\ShipmentRepository;
use App\Services\CargoBarcodeService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function __construct(
        private readonly ShipmentRepository $shipments,
        private readonly CargoBarcodeService $barcodeService
    )
    {
    }

    public function home()
    {
        return view('public.home', [
            'stats' => [
                'shipments' => '125K+',
                'hubs' => 42,
                'on_time' => '98.2%',
                'enterprise_clients' => 600,
            ],
            'latestPosts' => BlogPost::published()->latest('published_at')->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('public.about');
    }

    public function services()
    {
        return view('public.services');
    }

    public function serviceDetail(string $service)
    {
        $services = [
            'local-delivery' => [
                'title' => 'Local Delivery',
                'subtitle' => 'Fast urban movement with zone-level control and predictable same-day commitments.',
                'overview' => 'Built for high-density city operations, our local delivery service combines hub discipline, route intelligence, and live control-tower monitoring to keep same-day movement reliable even during peak windows.',
                'kpis' => [
                    ['label' => 'City Coverage', 'value' => '90+ zones'],
                    ['label' => 'Same Day Fulfillment', 'value' => '98%'],
                    ['label' => 'Average Dispatch', 'value' => '22 min'],
                    ['label' => 'Proof Capture', 'value' => '100%'],
                ],
                'features' => [
                    'Same-day pickup and delivery windows with SLA-level governance.',
                    'Dedicated city dispatch lanes based on demand and cut-off cycles.',
                    'Live rider movement visibility with milestone updates for every stop.',
                    'Priority escalation desk for urgent and high-value consignments.',
                    'COD and reverse pickup support for retail and D2C operations.',
                    'OTP or signature-based proof of delivery for controlled closure.',
                ],
                'process' => [
                    ['title' => 'Pickup Booking', 'desc' => 'Orders are ingested via panel/API and grouped by serviceable micro-zones.'],
                    ['title' => 'Smart Dispatch', 'desc' => 'Runs are assigned using route and capacity logic to reduce first-mile delays.'],
                    ['title' => 'Live Monitoring', 'desc' => 'Control tower tracks en-route events and handles exceptions in real time.'],
                    ['title' => 'Delivery Closure', 'desc' => 'OTP/signature proof is captured instantly and shared in dashboard updates.'],
                ],
                'use_cases' => [
                    ['title' => 'Retail Replenishment', 'desc' => 'Move inventory from local hubs to stores multiple times per day without stock-out risk.'],
                    ['title' => 'D2C Last Mile', 'desc' => 'Deliver consumer orders within city limits with predictable slots and instant POD updates.'],
                    ['title' => 'Critical Spare Parts', 'desc' => 'Provide emergency same-day movement for manufacturing and service networks.'],
                    ['title' => 'Lab and Healthcare Samples', 'desc' => 'Manage time-sensitive collections and city-wide drops with strict handoff controls.'],
                ],
                'faqs' => [
                    ['q' => 'Do you support same-day delivery for all pin codes?', 'a' => 'Same-day coverage depends on lane distance, cut-off, and volume profile. We confirm zone-wise eligibility during onboarding.'],
                    ['q' => 'Can we get live tracking links for end customers?', 'a' => 'Yes. We provide tracking visibility through dashboard views and shipment milestone updates.'],
                    ['q' => 'Is reverse pickup available?', 'a' => 'Yes, reverse pickup workflows are available for returns, exchanges, and failed deliveries.'],
                ],
            ],
            'intercity-delivery' => [
                'title' => 'Intercity Delivery',
                'subtitle' => 'Reliable cargo movement across major city corridors with strong transit governance.',
                'overview' => 'Our intercity network is designed for predictable movement between major demand centers. We combine lane planning, hub throughput controls, and shipment-level exception handling to protect delivery timelines.',
                'kpis' => [
                    ['label' => 'Active City Pairs', 'value' => '250+'],
                    ['label' => 'On-Time Transit', 'value' => '97.4%'],
                    ['label' => 'Hub Scan Accuracy', 'value' => '99.8%'],
                    ['label' => 'Escalation TAT', 'value' => '<30 min'],
                ],
                'features' => [
                    'Hub-to-hub milestone scanning with chain-of-custody visibility.',
                    'Linehaul schedules aligned to volume forecasts and dispatch windows.',
                    'Transit exception workflows with proactive incident communication.',
                    'SLA-driven dispatch controls for premium and economy service levels.',
                    'Cross-dock support to avoid unnecessary storage dwell time.',
                    'Centralized billing and lane-level performance reporting.',
                ],
                'process' => [
                    ['title' => 'Lane Planning', 'desc' => 'City pairs are mapped to predefined schedules based on volume and urgency.'],
                    ['title' => 'Hub Induction', 'desc' => 'Shipments are scanned and sorted at origin hub before linehaul departure.'],
                    ['title' => 'Linehaul Transit', 'desc' => 'Cargo moves on planned corridors with checkpoint updates at transit nodes.'],
                    ['title' => 'Destination Delivery', 'desc' => 'Destination hub releases cargo for final-mile dispatch with POD closure.'],
                ],
                'use_cases' => [
                    ['title' => 'Ecommerce Intercity Movement', 'desc' => 'Move daily order volumes between metro and tier-2 destinations efficiently.'],
                    ['title' => 'Distributor-to-Dealer Shipments', 'desc' => 'Run scheduled deliveries for dealer networks with fixed weekly plans.'],
                    ['title' => 'Project Material Transfers', 'desc' => 'Send controlled cargo between facilities with milestone-based monitoring.'],
                    ['title' => 'Regional Spare Distribution', 'desc' => 'Support service networks with time-defined replenishment cycles.'],
                ],
                'faqs' => [
                    ['q' => 'Can I choose different service levels by lane?', 'a' => 'Yes, premium and standard service levels can be configured by city pair and shipment type.'],
                    ['q' => 'How are delays handled?', 'a' => 'Our control tower triggers exception protocols with escalation, reroute, and priority handoff options.'],
                    ['q' => 'Do you provide regular lane reports?', 'a' => 'Yes, clients get lane-level delivery, transit, and exception performance summaries.'],
                ],
            ],
            'interstate-delivery' => [
                'title' => 'Interstate Delivery',
                'subtitle' => 'Long-haul cargo execution across regions with connected hubs and managed routes.',
                'overview' => 'For long-haul and regional cargo, our interstate service focuses on route resilience, checkpoint discipline, and operational continuity. It is built for businesses that need controlled movement over long distances.',
                'kpis' => [
                    ['label' => 'States Served', 'value' => '26'],
                    ['label' => 'Linehaul Reliability', 'value' => '96.8%'],
                    ['label' => 'Avg. Damage Rate', 'value' => '<0.3%'],
                    ['label' => 'Monthly Capacity', 'value' => '45K tons'],
                ],
                'features' => [
                    'Regional hub network with long-haul continuity planning.',
                    'High-volume freight handling for palletized and loose cargo.',
                    'Route optimization workflows with risk-aware alternates.',
                    'Mandatory scan checkpoints before route transitions.',
                    'Proof-based delivery closure with consignee verification.',
                    'Dedicated planning support for recurring freight lanes.',
                ],
                'process' => [
                    ['title' => 'Freight Consolidation', 'desc' => 'Cargo is grouped by corridor and delivery priority at origin nodes.'],
                    ['title' => 'Interstate Dispatch', 'desc' => 'Linehaul vehicles depart on approved routes with compliance checks.'],
                    ['title' => 'Transit Governance', 'desc' => 'Checkpoint events are captured and monitored for timeline adherence.'],
                    ['title' => 'Destination Handover', 'desc' => 'Final unloading and consignee confirmation complete service closure.'],
                ],
                'use_cases' => [
                    ['title' => 'Manufacturing Inbound Freight', 'desc' => 'Ensure multi-state movement of components into plants without schedule breakage.'],
                    ['title' => 'FMCG Secondary Distribution', 'desc' => 'Move stock into regional depots at consistent weekly cadence.'],
                    ['title' => 'Large Order Dispatch Programs', 'desc' => 'Handle festive or campaign-led long-haul surges with planned capacity.'],
                    ['title' => 'Engineering and Capital Goods', 'desc' => 'Support controlled transit for heavy and project-bound consignments.'],
                ],
                'faqs' => [
                    ['q' => 'Can you manage scheduled recurring linehaul?', 'a' => 'Yes, we support fixed and rolling schedules with capacity reservation by lane.'],
                    ['q' => 'How do you minimize in-transit risk?', 'a' => 'We enforce checkpoint scanning, lane SOPs, and proactive exception controls.'],
                    ['q' => 'Do you support both FTL and part loads?', 'a' => 'Yes, interstate programs can be tailored for full-truck or consolidated movement.'],
                ],
            ],
            'warehousing' => [
                'title' => 'Warehousing',
                'subtitle' => 'Managed storage, scan-led sorting, and dispatch readiness for scalable operations.',
                'overview' => 'Our warehousing service provides operational control from receiving to dispatch. With scan-based inventory flows, structured put-away, and outbound staging, businesses get speed without losing stock accuracy.',
                'kpis' => [
                    ['label' => 'Storage Footprint', 'value' => '1M+ sq ft'],
                    ['label' => 'Inventory Accuracy', 'value' => '99.6%'],
                    ['label' => 'Dispatch SLA Adherence', 'value' => '98.1%'],
                    ['label' => 'Order Turnaround', 'value' => '<6 hrs'],
                ],
                'features' => [
                    'Inbound receiving with SKU-level scan and discrepancy handling.',
                    'Bin-level storage controls and inventory visibility by location.',
                    'Cross-docking and rapid outbound staging for time-critical orders.',
                    'Batch and wave picking support for volume fulfilment cycles.',
                    'Cycle counting workflows to maintain stock integrity.',
                    'Dispatch SLA management linked to transport planning.',
                ],
                'process' => [
                    ['title' => 'Inbound Receiving', 'desc' => 'Goods are verified against ASN/PO and inducted with scan records.'],
                    ['title' => 'Put-Away and Storage', 'desc' => 'Inventory is placed by storage logic for efficient retrieval and control.'],
                    ['title' => 'Order Processing', 'desc' => 'Picking, packing, and QA checks are executed by outbound priority.'],
                    ['title' => 'Dispatch and Reconciliation', 'desc' => 'Shipments are staged, loaded, and reconciled against manifest records.'],
                ],
                'use_cases' => [
                    ['title' => 'Ecommerce Fulfilment', 'desc' => 'Operate fast-moving stock with predictable pick-pack-dispatch timelines.'],
                    ['title' => 'Spare Parts Storage', 'desc' => 'Maintain SKU-level control for high-variation technical inventory.'],
                    ['title' => 'Seasonal Overflow Capacity', 'desc' => 'Absorb temporary volume spikes without disrupting core operations.'],
                    ['title' => 'Regional Distribution Centers', 'desc' => 'Support zone-based replenishment to reduce downstream lead times.'],
                ],
                'faqs' => [
                    ['q' => 'Can warehousing be bundled with transportation?', 'a' => 'Yes, we can combine storage and linehaul/last-mile movement under a single workflow.'],
                    ['q' => 'Do you support cycle count and reconciliation?', 'a' => 'Yes, cycle count calendars and discrepancy reports are part of standard operations.'],
                    ['q' => 'What inventory visibility is available?', 'a' => 'You get dashboard-level stock status, movement logs, and dispatch readiness views.'],
                ],
            ],
            'b2b-logistics' => [
                'title' => 'B2B Logistics',
                'subtitle' => 'Structured business cargo movement for distribution, plant supply, and dealer networks.',
                'overview' => 'Our B2B logistics model is purpose-built for predictable business movement. From bulk dispatch planning to billing governance, it supports distributors, manufacturers, and enterprise networks with operational consistency.',
                'kpis' => [
                    ['label' => 'Enterprise Clients', 'value' => '600+'],
                    ['label' => 'Lane Compliance', 'value' => '97.9%'],
                    ['label' => 'Billing Accuracy', 'value' => '99.5%'],
                    ['label' => 'Account Review Cycle', 'value' => 'Weekly'],
                ],
                'features' => [
                    'Bulk shipment workflows for recurring business dispatch programs.',
                    'Scheduled lane operations across distributor and dealer corridors.',
                    'Contract-linked billing and invoice support for finance teams.',
                    'Dedicated account coordination and periodic performance reviews.',
                    'SLA and penalty mapping for high-accountability movement.',
                    'Proof and documentation workflows aligned to enterprise audits.',
                ],
                'process' => [
                    ['title' => 'Program Design', 'desc' => 'Shipment patterns, lanes, and service levels are configured per account.'],
                    ['title' => 'Execution Calendar', 'desc' => 'Planned dispatches follow fixed weekly and monthly movement schedules.'],
                    ['title' => 'Control Tower Review', 'desc' => 'Exceptions, escalations, and SLA metrics are monitored centrally.'],
                    ['title' => 'Billing and Governance', 'desc' => 'Invoices and reports are generated with lane and service breakups.'],
                ],
                'use_cases' => [
                    ['title' => 'Dealer Replenishment Networks', 'desc' => 'Move stock from central nodes to dealer points on repeat cycles.'],
                    ['title' => 'Plant-to-Distributor Freight', 'desc' => 'Support outbound dispatch from manufacturing units with strict cut-offs.'],
                    ['title' => 'Project-Based Enterprise Lanes', 'desc' => 'Deliver dedicated movement plans for seasonal or contract projects.'],
                    ['title' => 'Multi-Branch Inventory Transfers', 'desc' => 'Balance stock across business branches with controlled internal logistics.'],
                ],
                'faqs' => [
                    ['q' => 'Do you provide account-specific SOPs?', 'a' => 'Yes, each enterprise account can have tailored SOPs, escalations, and reporting formats.'],
                    ['q' => 'Can billing be split by branch or cost center?', 'a' => 'Yes, billing structures can be configured by lane, branch, or service category.'],
                    ['q' => 'How often are performance reviews conducted?', 'a' => 'We typically run weekly operational reviews and monthly business reviews.'],
                ],
            ],
            'international-logistics' => [
                'title' => 'International Logistics',
                'subtitle' => 'Cross-border shipment support with transparent processes and business-grade reliability.',
                'overview' => 'Our international logistics service helps businesses move cargo globally with better visibility and process confidence. We support shipment planning, documentation readiness, and milestone communication throughout the journey.',
                'kpis' => [
                    ['label' => 'Global Trade Lanes', 'value' => '120+'],
                    ['label' => 'Document Accuracy', 'value' => '99.1%'],
                    ['label' => 'Milestone Visibility', 'value' => 'End-to-end'],
                    ['label' => 'Support Availability', 'value' => '24/7'],
                ],
                'features' => [
                    'Global lane facilitation across priority export and import corridors.',
                    'Documentation guidance to reduce compliance and handoff errors.',
                    'Milestone communication from origin booking to destination delivery.',
                    'Business support desk for time-sensitive cross-border movements.',
                    'Consolidation options for optimized international dispatch costs.',
                    'Coordination support for multimodal handoffs and schedules.',
                ],
                'process' => [
                    ['title' => 'Requirement Scoping', 'desc' => 'Lane, cargo profile, and timeline requirements are validated upfront.'],
                    ['title' => 'Documentation Readiness', 'desc' => 'Required shipment documents are prepared and verified before movement.'],
                    ['title' => 'Transit Coordination', 'desc' => 'Milestones are tracked across handoff points and communicated regularly.'],
                    ['title' => 'Destination Completion', 'desc' => 'Final delivery and proof workflows close the shipment lifecycle.'],
                ],
                'use_cases' => [
                    ['title' => 'Export Programs for Manufacturers', 'desc' => 'Support regular outbound movement to overseas buyers with structured planning.'],
                    ['title' => 'Import Supply Continuity', 'desc' => 'Coordinate inbound components for plants with timeline-driven operations.'],
                    ['title' => 'Cross-Border Ecommerce Support', 'desc' => 'Manage retail cargo movement with clear status milestones and updates.'],
                    ['title' => 'Project Cargo Coordination', 'desc' => 'Handle specialized loads requiring controlled multi-leg execution.'],
                ],
                'faqs' => [
                    ['q' => 'Do you help with documentation workflow?', 'a' => 'Yes, our team supports documentation planning and readiness checks before dispatch.'],
                    ['q' => 'Can I track the shipment journey milestones?', 'a' => 'Yes, milestone communication is provided from booking through final closure.'],
                    ['q' => 'Do you support both import and export movement?', 'a' => 'Yes, we support both directions based on lane and cargo requirements.'],
                ],
            ],
            'third-party-logistics' => [
                'title' => '3PL Logistics',
                'subtitle' => 'End-to-end third-party logistics to power your fulfilment and delivery ecosystem.',
                'overview' => 'Our 3PL model combines warehousing, transportation, and control-tower workflows into one integrated operating system for your brand. It is ideal for businesses that want scale without building in-house logistics infrastructure.',
                'kpis' => [
                    ['label' => 'Integrated Accounts', 'value' => '300+'],
                    ['label' => 'Order Fill Rate', 'value' => '98.7%'],
                    ['label' => 'Ops Visibility', 'value' => 'Real-time'],
                    ['label' => 'Scalability', 'value' => 'Peak-ready'],
                ],
                'features' => [
                    'Integrated storage, linehaul, and last-mile delivery operations.',
                    'Order-to-delivery orchestration under one operational command layer.',
                    'Scalable fulfilment processes for seasonal and campaign peaks.',
                    'Performance reporting with SLA and exception trend analytics.',
                    'Returns and reverse logistics workflows for closed-loop operations.',
                    'Single-point ownership for multi-node logistics execution.',
                ],
                'process' => [
                    ['title' => 'Onboarding and Integration', 'desc' => 'Business rules, order flows, and service levels are mapped to our system.'],
                    ['title' => 'Fulfilment Operations', 'desc' => 'Inventory, picking, packing, and dispatch are executed via standardized SOPs.'],
                    ['title' => 'Transport Orchestration', 'desc' => 'Linehaul and last-mile legs are coordinated through control tower monitoring.'],
                    ['title' => 'Performance Governance', 'desc' => 'SLA dashboards and monthly reviews drive continuous optimization.'],
                ],
                'use_cases' => [
                    ['title' => 'Omnichannel Brands', 'desc' => 'Run one logistics backbone for ecommerce, retail, and distributor channels.'],
                    ['title' => 'Fast-Growth D2C Businesses', 'desc' => 'Scale fulfilment and delivery quickly without infrastructure build-out.'],
                    ['title' => 'Multi-Warehouse Operations', 'desc' => 'Coordinate inventory and dispatch across distributed storage nodes.'],
                    ['title' => 'Returns-Heavy Categories', 'desc' => 'Operate forward and reverse logistics with tight exception handling.'],
                ],
                'faqs' => [
                    ['q' => 'Is 3PL suitable for mid-sized businesses?', 'a' => 'Yes, 3PL helps mid-sized businesses scale operations without large capex investments.'],
                    ['q' => 'Can you handle returns with forward logistics?', 'a' => 'Yes, reverse logistics can be configured alongside forward fulfilment workflows.'],
                    ['q' => 'Will we get performance visibility?', 'a' => 'Yes, dashboards and periodic reviews provide complete operational visibility.'],
                ],
            ],
        ];

        abort_unless(isset($services[$service]), 404);

        return view('public.service_detail', [
            'serviceKey' => $service,
            'serviceData' => $services[$service],
        ]);
    }

    public function tracking(Request $request)
    {
        $shipment = null;
        $barcodeValidation = null;

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'tracking_id' => ['required', 'regex:/^AGC-[A-Z]{3}-\\d{6}$/'],
            ]);

            $shipment = $this->shipments->findByTrackingId($validated['tracking_id']);
        }

        return view('public.tracking', compact('shipment', 'barcodeValidation'));
    }

    public function barcodeValidate(Request $request)
    {
        $validated = $request->validate([
            'tracking_id' => ['required', 'regex:/^AGC-[A-Z]{3}-\\d{6}$/'],
            'barcode_payload' => ['required', 'string', 'max:120'],
        ]);

        $barcodeValidation = $this->barcodeService->validatePayload(
            $validated['barcode_payload'],
            $validated['tracking_id']
        );

        if (!$barcodeValidation['valid']) {
            return back()->withErrors(['barcode_payload' => $barcodeValidation['error']])->withInput();
        }

        $shipment = $this->shipments->findByTrackingId($barcodeValidation['tracking_id']);

        return view('public.tracking', [
            'shipment' => $shipment,
            'barcodeValidation' => $barcodeValidation,
        ]);
    }

    public function quote(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'name' => 'required|string|max:120',
                'email' => 'required|email',
                'phone' => 'required|string|max:20',
                'origin_city' => 'required|string|max:80',
                'destination_city' => 'required|string|max:80',
                'weight_kg' => 'required|numeric|min:0.1',
                'service_type' => 'required|string|max:50',
                'notes' => 'nullable|string|max:1000',
            ]);

            QuoteRequest::create($data);

            return back()->with('success', 'Quote request submitted successfully.');
        }

        return view('public.quote');
    }

    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required|string|max:120',
                'email' => 'required|email',
                'message' => 'required|string|max:2000',
            ]);

            return back()->with('success', 'Your message has been submitted.');
        }

        return view('public.contact');
    }

    public function network()
    {
        return view('public.network');
    }

    public function industries()
    {
        return view('public.industries');
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function careers()
    {
        $jobs = CareerJob::query()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('public.careers', [
            'jobs' => $jobs,
            'careersStats' => [
                'open_roles' => $jobs->count(),
                'departments' => $jobs->pluck('department')->filter()->unique()->count(),
                'locations' => $jobs->pluck('location')->filter()->unique()->count(),
            ],
        ]);
    }

    public function applyCareer(Request $request)
    {
        $validated = $request->validate([
            'career_job_id' => 'required|exists:career_jobs,id',
            'full_name' => 'required|string|max:160',
            'email' => 'required|email|max:180',
            'phone' => 'required|string|max:30',
            'city' => 'nullable|string|max:120',
            'experience_years' => 'nullable|numeric|min:0|max:50',
            'current_company' => 'nullable|string|max:160',
            'resume_link' => 'nullable|url|max:500',
            'resume_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter' => 'required|string|max:3000',
        ]);

        if (empty($validated['resume_link']) && !$request->hasFile('resume_file')) {
            return back()
                ->withErrors(['resume_file' => 'Please provide either a resume link or upload a resume file.'])
                ->withInput();
        }

        $job = CareerJob::query()->where('is_active', true)->findOrFail($validated['career_job_id']);

        $resumePath = $request->hasFile('resume_file')
            ? $request->file('resume_file')->store('career-resumes', 'public')
            : null;

        CareerApplication::create([
            ...$validated,
            'career_job_id' => $job->id,
            'resume_path' => $resumePath,
            'status' => 'new',
        ]);

        return redirect()
            ->route('careers')
            ->with('success', 'Application submitted successfully. Our team will contact you soon.');
    }

    public function privacyPolicy()
    {
        return view('public.privacy');
    }

    public function terms()
    {
        return view('public.terms');
    }

    public function blogIndex()
    {
        $posts = BlogPost::published()->latest('published_at')->paginate(9);

        return view('public.blog.index', compact('posts'));
    }

    public function blogShow(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();

        return view('public.blog.show', compact('post'));
    }
}
