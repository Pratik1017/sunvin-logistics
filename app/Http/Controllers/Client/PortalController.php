<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Hub;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PickupRequest;
use App\Models\Shipment;
use App\Models\TrackingLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\CargoBarcodeService;
use App\Services\NotificationService;
use App\Services\TrackingIdService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PortalController extends Controller
{
    public function __construct(
        private readonly TrackingIdService $trackingIdService,
        private readonly CargoBarcodeService $barcodeService,
        private readonly NotificationService $notificationService
    )
    {
    }

    public function dashboard(Request $request)
    {
        $customer = $request->user()->customer;
        $customerId = $customer->id;

        // Load recent shipments with proof in one query
        $shipments = Shipment::with('deliveryProof')
            ->where('customer_id', $customerId)
            ->latest()
            ->take(5)
            ->get();

        $shipmentIds = $shipments->pluck('id')->toArray();

        // Get latest tracking log per shipment
        $latestTrackingByShipment = [];
        if (!empty($shipmentIds)) {
            $latestTrackingByShipment = TrackingLog::whereIn('shipment_id', $shipmentIds)
                ->orderByDesc('created_at')
                ->get()
                ->unique('shipment_id')
                ->keyBy('shipment_id');
        }

        // Consolidate ALL stats into a single efficient query
        $statsData = Shipment::where('customer_id', $customerId)
            ->selectRaw("
                COUNT(*) as total_shipments,
                SUM(CASE WHEN status != 'delivered' THEN 1 ELSE 0 END) as active_shipments,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_shipments
            ")->first();

        // Get proof ready count
        $proofReady = Shipment::where('customer_id', $customerId)
            ->where('status', 'delivered')
            ->whereHas('deliveryProof', fn ($q) => $q->whereNotNull('photo_path'))
            ->count();

        $stats = [
            'active_shipments' => (int) ($statsData->active_shipments ?? 0),
            'delivered_shipments' => (int) ($statsData->delivered_shipments ?? 0),
            'proof_ready' => $proofReady,
            'pickup_requests' => 0,
        ];

        // Get invoice and pickup stats
        $invoiceStats = Invoice::where('customer_id', $customerId)
            ->selectRaw("
                SUM(CASE WHEN status IN ('issued', 'overdue') THEN 1 ELSE 0 END) as pending_count,
                SUM(total_amount) as total_amount
            ")->first();

        $invoiceTotal = (float) ($invoiceStats->total_amount ?? 0);
        $pendingInvoices = (int) ($invoiceStats->pending_count ?? 0);
        $pickupCount = PickupRequest::where('customer_id', $customerId)->count();
        $stats['pickup_requests'] = $pickupCount;

        // Get remaining data with optimized queries
        $outstandingInvoices = Invoice::where('customer_id', $customerId)
            ->whereIn('status', ['issued', 'overdue'])
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date asc')
            ->take(5)
            ->get();

        $recentPickupRequests = PickupRequest::where('customer_id', $customerId)
            ->latest()
            ->take(5)
            ->get();

        $deliveryNotifications = Notification::where('user_id', $request->user()->id)
            ->latest()
            ->take(5)
            ->get();

        $systemNotifications = [
            [
                'level' => $pendingInvoices > 0 ? 'warning' : 'success',
                'message' => $pendingInvoices > 0
                    ? $pendingInvoices . ' invoices require payment action.'
                    : 'No pending invoices. Billing is up to date.',
            ],
            [
                'level' => $stats['proof_ready'] < $stats['delivered_shipments'] ? 'info' : 'success',
                'message' => $stats['proof_ready'] < $stats['delivered_shipments']
                    ? 'Some delivered shipments are waiting for proof photo upload.'
                    : 'All delivered shipments have proof photos available.',
            ],
            [
                'level' => $pickupCount > 0 ? 'info' : 'info',
                'message' => 'You have submitted ' . $pickupCount . ' pickup requests so far.',
            ],
        ];

        // SLA breaches
        $slaBreaches = [
            'lateDeliveries' => Shipment::where('customer_id', $customerId)
                ->whereNotNull('pickup_scheduled_at')
                ->where('pickup_scheduled_at', '<', now()->subHours(24))
                ->where('status', '!=', 'delivered')
                ->count(),
            'overdueInvoices' => Invoice::where('customer_id', $customerId)
                ->whereIn('status', ['issued', 'overdue'])
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', now()->toDateString())
                ->count(),
            'oldPickupRequests' => PickupRequest::where('customer_id', $customerId)
                ->where('status', 'pending')
                ->where('requested_at', '<', now()->subHours(24))
                ->count(),
        ];

        return view('client.dashboard', compact('shipments', 'invoiceTotal', 'pendingInvoices', 'pickupCount', 'stats', 'outstandingInvoices', 'recentPickupRequests', 'systemNotifications', 'deliveryNotifications', 'slaBreaches', 'latestTrackingByShipment'));
    }

    public function exportDashboardQueue(Request $request, string $queue, string $format)
    {
        if (!in_array($format, ['csv', 'pdf'], true)) {
            abort(404);
        }

        $customerId = $request->user()->customer->id;
        [$title, $headers, $rows] = $this->buildDashboardQueueExport($customerId, $queue);
        $this->logExportAudit($request, $queue, $format, count($rows));

        if ($format === 'csv') {
            return $this->streamCsv("client-{$queue}.csv", $headers, $rows);
        }

        $pdf = Pdf::loadView('exports.queue_pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now(),
        ]);

        return $pdf->download("client-{$queue}.pdf");
    }

    public function shipments(Request $request)
    {
        $customer = $request->user()->customer;
        $shipments = Shipment::with(['deliveryProof', 'trackingLogs'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('client.shipments', compact('shipments'));
    }

    public function downloadShipment(Request $request, Shipment $shipment)
    {
        abort_unless($shipment->customer_id === $request->user()->customer->id, 403);

        $shipment->load(['originHub', 'destinationHub', 'vehicle', 'driver.user', 'trackingLogs', 'deliveryProof']);

        $barcodePayload = $this->barcodeService->buildPayload($shipment->tracking_id);
        $barcodeSvg = $this->barcodeService->renderSvg($barcodePayload);
        $barcodeDataUri = 'data:image/svg+xml;base64,' . base64_encode($barcodeSvg);

        $logoSvgPath = resource_path('images/logo-for-pdf.svg');
        $logoSvg = is_file($logoSvgPath) ? file_get_contents($logoSvgPath) : null;
        $logoDataUri = $logoSvg ? 'data:image/svg+xml;base64,' . base64_encode($logoSvg) : null;

        $viewData = [
            'shipment' => $shipment,
            'barcodePayload' => $barcodePayload,
            'barcodeSvg' => $barcodeSvg,
            'barcodeDataUri' => $barcodeDataUri,
            'logoSvg' => $logoSvg,
            'logoDataUri' => $logoDataUri,
        ];

        try {
            $pdf = Pdf::loadView('client.shipment_pdf', $viewData);

            return $pdf->download("shipment-{$shipment->tracking_id}.pdf");
        } catch (Throwable $e) {
            if (str_contains(strtolower($e->getMessage()), 'gd extension')) {
                return response(view('client.shipment_pdf', $viewData)->render(), 200, [
                    'Content-Type' => 'text/html; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="shipment-' . $shipment->tracking_id . '.html"',
                ]);
            }

            throw $e;
        }
    }

    public function bookShipment()
    {
        return view('client.book', ['hubs' => Hub::orderBy('city')->get()]);
    }

    public function storeShipment(Request $request)
    {
        $validated = $request->validate([
            'origin_hub_id' => 'required|exists:hubs,id',
            'destination_hub_id' => 'required|exists:hubs,id|different:origin_hub_id',
            'service_type' => 'required|string|max:50',
            'sender_name' => 'required|string|max:120',
            'sender_phone' => 'required|string|max:20',
            'pickup_address' => 'required|string|max:1000',
            'receiver_name' => 'required|string|max:120',
            'receiver_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string|max:1000',
            'weight_kg' => 'required|numeric|min:0.1',
        ]);

        $originHub = Hub::findOrFail($validated['origin_hub_id']);

        $shipment = Shipment::create([
            ...$validated,
            'customer_id' => $request->user()->customer->id,
            'tracking_id' => $this->trackingIdService->generate($originHub->city_code),
            'status' => 'booked',
            'charge_amount' => round($validated['weight_kg'] * 40, 2),
        ]);

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => 'booked',
            'remarks' => 'Shipment booked via client portal',
            'location' => $originHub->city,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('client.shipments')->with('success', 'Shipment booked successfully.');
    }

    public function invoices(Request $request)
    {
        $customerId = $request->user()->customer->id;
        $invoices = Invoice::where('customer_id', $customerId)->latest()->paginate(10);

        return view('client.invoices', compact('invoices'));
    }

    public function showInvoice(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->customer_id === $request->user()->customer->id, 403);

        $invoice->load(['shipment.originHub', 'shipment.destinationHub', 'shipment.vehicle']);
        $barcodePayload = $invoice->shipment ? $this->barcodeService->buildPayload($invoice->shipment->tracking_id) : null;

        return view('client.invoice_show', [
            'invoice' => $invoice,
            'barcodePayload' => $barcodePayload,
            'barcodeSvg' => $barcodePayload ? $this->barcodeService->renderSvg($barcodePayload, 56) : null,
        ]);
    }

    public function downloadInvoice(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->customer_id === $request->user()->customer->id, 403);

        $invoice->load(['customer.user', 'shipment.originHub', 'shipment.destinationHub', 'shipment.vehicle']);

        $barcodePayload = $invoice->shipment ? $this->barcodeService->buildPayload($invoice->shipment->tracking_id) : null;
        $barcodeSvg = $barcodePayload ? $this->barcodeService->renderSvg($barcodePayload) : null;
        $barcodeDataUri = $barcodeSvg ? 'data:image/svg+xml;base64,' . base64_encode($barcodeSvg) : null;

        $logoSvgPath = resource_path('images/logo-for-pdf.svg');
        $logoSvg = is_file($logoSvgPath) ? file_get_contents($logoSvgPath) : null;
        $logoDataUri = $logoSvg ? 'data:image/svg+xml;base64,' . base64_encode($logoSvg) : null;

        $viewData = [
            'invoice' => $invoice,
            'barcodePayload' => $barcodePayload,
            'barcodeSvg' => $barcodeSvg,
            'barcodeDataUri' => $barcodeDataUri,
            'logoSvg' => $logoSvg,
            'logoDataUri' => $logoDataUri,
        ];

        try {
            $pdf = Pdf::loadView('client.invoice_pdf', $viewData);

            return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
        } catch (Throwable $e) {
            if (str_contains(strtolower($e->getMessage()), 'gd extension')) {
                return response(view('client.invoice_pdf', $viewData)->render(), 200, [
                    'Content-Type' => 'text/html; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="invoice-' . $invoice->invoice_number . '.html"',
                ]);
            }

            throw $e;
        }
    }

    public function payments(Request $request)
    {
        $customerId = $request->user()->customer->id;
        $payments = Payment::where('customer_id', $customerId)->latest()->paginate(10);

        return view('client.payments', compact('payments'));
    }

    public function profile(Request $request)
    {
        return view('client.profile', ['user' => $request->user()]);
    }

    public function pickupRequest(Request $request)
    {
        $validated = $request->validate([
            'pickup_address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:500',
            'shipment_id' => 'nullable|exists:shipments,id',
        ]);

        PickupRequest::create([
            'customer_id' => $request->user()->customer->id,
            'shipment_id' => $validated['shipment_id'] ?? null,
            'pickup_address' => $validated['pickup_address'],
            'requested_at' => now(),
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Pickup request submitted successfully.');
    }

    public function requestShipmentSupport(Request $request, Shipment $shipment)
    {
        abort_unless($shipment->customer_id === $request->user()->customer->id, 403);

        $validated = $request->validate([
            'request_type' => 'required|in:dispute,redelivery',
            'notes' => 'required|string|max:500',
        ]);

        $eventType = $validated['request_type'] === 'redelivery'
            ? 'redelivery_requested'
            : 'customer_dispute';

        $remarks = ($validated['request_type'] === 'redelivery'
            ? 'Customer requested redelivery.'
            : 'Customer raised delivery dispute.')
            . ' Notes: ' . $validated['notes'];

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => $eventType,
            'remarks' => $remarks,
            'location' => 'Client Portal',
            'updated_by' => $request->user()->id,
        ]);

        $opsUsers = User::whereIn('role', ['super_admin', 'operations_manager', 'hub_manager'])
            ->where('is_active', true)
            ->pluck('id');

        foreach ($opsUsers as $opsUserId) {
            $this->notificationService->queueShipmentUpdate(
                $opsUserId,
                $shipment->id,
                $eventType,
                "Client support request for shipment {$shipment->tracking_id}: {$validated['request_type']}"
            );
        }

        $driverUserId = $shipment->driver?->user_id;
        if ($driverUserId) {
            $this->notificationService->queueShipmentUpdate(
                $driverUserId,
                $shipment->id,
                $eventType,
                "Client requested {$validated['request_type']} for shipment {$shipment->tracking_id}."
            );
        }

        return back()->with('success', 'Support request submitted successfully. Operations team will review shortly.');
    }

    public function deleteNotification(Request $request, Notification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 403, 'You can only delete your own notifications.');

        $notification->delete();

        return back()->with('success', 'Notification deleted successfully.');
    }

    public function clearNotifications(Request $request)
    {
        Notification::query()
            ->where('user_id', $request->user()->id)
            ->delete();

        return back()->with('success', 'All notifications cleared successfully.');
    }

    private function buildDashboardQueueExport(int $customerId, string $queue): array
    {
        return match ($queue) {
            'recent-shipments' => [
                'Client Queue - Recent Shipments',
                ['Tracking ID', 'Status', 'Service', 'Proof Uploaded', 'Created At'],
                Shipment::with('deliveryProof')
                    ->where('customer_id', $customerId)
                    ->latest()
                    ->take(50)
                    ->get()
                    ->map(fn (Shipment $shipment) => [
                        $shipment->tracking_id,
                        strtoupper((string) $shipment->status),
                        strtoupper((string) $shipment->service_type),
                        $shipment->deliveryProof?->photo_path ? 'YES' : 'NO',
                        optional($shipment->created_at)->format('Y-m-d H:i:s'),
                    ])->all(),
            ],
            'outstanding-invoices' => [
                'Client Queue - Outstanding Invoices',
                ['Invoice Number', 'Amount', 'Status', 'Due Date'],
                Invoice::where('customer_id', $customerId)
                    ->whereIn('status', ['issued', 'overdue'])
                    ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date asc')
                    ->get()
                    ->map(fn (Invoice $invoice) => [
                        $invoice->invoice_number,
                        number_format((float) $invoice->total_amount, 2),
                        strtoupper((string) $invoice->status),
                        optional($invoice->due_date)->format('Y-m-d'),
                    ])->all(),
            ],
            'recent-pickups' => [
                'Client Queue - Recent Pickup Requests',
                ['Pickup ID', 'Address', 'Status', 'Requested At'],
                PickupRequest::where('customer_id', $customerId)
                    ->latest()
                    ->take(50)
                    ->get()
                    ->map(fn (PickupRequest $pickup) => [
                        (string) $pickup->id,
                        $pickup->pickup_address,
                        strtoupper((string) $pickup->status),
                        optional($pickup->requested_at)->format('Y-m-d H:i:s'),
                    ])->all(),
            ],
            default => abort(404),
        };
    }

    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function logExportAudit(Request $request, string $queue, string $format, int $rowCount): void
    {
        Log::channel('export_audit')->info('dashboard_export', [
            'scope' => 'client',
            'user_id' => $request->user()?->id,
            'user_role' => $request->user()?->role,
            'queue' => $queue,
            'format' => $format,
            'row_count' => $rowCount,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
