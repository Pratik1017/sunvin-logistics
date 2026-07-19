<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Hub;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PickupRequest;
use App\Models\Shipment;
use App\Models\TrackingLog;
use App\Models\Vehicle;
use App\Models\Warehouse;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService
    )
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $abilities = [
            'manage_drivers' => (bool) $user?->hasPermission('manage_drivers'),
            'manage_invoices' => (bool) $user?->hasPermission('manage_invoices'),
            'manage_payments' => (bool) $user?->hasPermission('manage_payments'),
            'manage_pickup_requests' => (bool) $user?->hasPermission('manage_pickup_requests'),
            'view_tracking_logs' => (bool) $user?->hasPermission('view_tracking_logs'),
            'manage_blog' => (bool) $user?->hasPermission('manage_blog'),
        ];

        // Consolidate shipment counts into a single query
        $shipmentCounts = Shipment::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
            SUM(CASE WHEN pickup_scheduled_at IS NOT NULL AND status != 'delivered' THEN 1 ELSE 0 END) as delays,
            SUM(CASE WHEN driver_id IS NULL AND status != 'delivered' THEN 1 ELSE 0 END) as unassigned,
            SUM(CASE WHEN status = 'delivery_exception' THEN 1 ELSE 0 END) as exceptions
        ")->first();

        $totalShipments = (int) $shipmentCounts->total;
        $deliveredShipments = (int) $shipmentCounts->delivered;

        $proofPending = Shipment::where('status', 'delivered')
            ->whereDoesntHave('deliveryProof', fn ($q) => $q->whereNotNull('photo_path'))
            ->count();

        $metrics = [
            'total_shipments' => $totalShipments,
            'revenue' => Payment::where('status', 'paid')->sum('amount'),
            'delivery_success_rate' => $totalShipments > 0
                ? round(($deliveredShipments / $totalShipments) * 100, 2)
                : 0,
            'delays' => (int) $shipmentCounts->delays,
            'pending_pickups' => PickupRequest::where('status', 'pending')->count(),
            'outstanding_invoices' => Invoice::whereIn('status', ['issued', 'overdue'])->count(),
            'unassigned_shipments' => (int) $shipmentCounts->unassigned,
            'delivery_exceptions' => (int) $shipmentCounts->exceptions,
            'proof_pending_deliveries' => $proofPending,
        ];

        $recentShipments = Shipment::with(['driver.user', 'customer.user'])->latest()->take(6)->get();
        $recentPickups = PickupRequest::with(['customer.user', 'shipment'])->latest()->take(6)->get();

        $priorityQueues = [
            'unassignedShipments' => Shipment::with('customer.user')
                ->whereNull('driver_id')
                ->where('status', '!=', 'delivered')
                ->latest()
                ->take(5)
                ->get(),
            'overdueInvoices' => Invoice::with(['customer.user', 'shipment'])
                ->whereIn('status', ['issued', 'overdue'])
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', now()->toDateString())
                ->orderBy('due_date')
                ->take(5)
                ->get(),
            'deliveryExceptions' => Shipment::with(['customer.user', 'driver.user'])
                ->where('status', 'delivery_exception')
                ->latest()
                ->take(5)
                ->get(),
        ];

        $availableDrivers = Driver::with('user')
            ->whereHas('user', fn ($query) => $query->where('is_active', true))
            ->orderByDesc('id')
            ->take(20)
            ->get();

        $notifications = [
            [
                'level' => $metrics['unassigned_shipments'] > 0 ? 'warning' : 'info',
                'message' => $metrics['unassigned_shipments'] > 0
                    ? $metrics['unassigned_shipments'] . ' shipments are waiting for driver assignment.'
                    : 'All active shipments are assigned to drivers.',
            ],
            [
                'level' => $metrics['proof_pending_deliveries'] > 0 ? 'warning' : 'success',
                'message' => $metrics['proof_pending_deliveries'] > 0
                    ? $metrics['proof_pending_deliveries'] . ' delivered shipments are missing proof photos.'
                    : 'Delivery proof photos are up to date.',
            ],
            [
                'level' => $metrics['delivery_exceptions'] > 0 ? 'warning' : 'success',
                'message' => $metrics['delivery_exceptions'] > 0
                    ? $metrics['delivery_exceptions'] . ' shipments are in delivery exception state.'
                    : 'No active delivery exceptions.',
            ],
            [
                'level' => $metrics['outstanding_invoices'] > 0 ? 'warning' : 'success',
                'message' => $metrics['outstanding_invoices'] > 0
                    ? $metrics['outstanding_invoices'] . ' invoices need payment follow-up.'
                    : 'No outstanding invoices in the billing queue.',
            ],
        ];

        $slaBreaches = [
            'pickupDelayed' => Shipment::whereNotNull('pickup_scheduled_at')
                ->where('status', 'booked')
                ->where('pickup_scheduled_at', '<', now())
                ->count(),
            'longInTransit' => Shipment::whereIn('status', ['picked_up', 'in_transit'])
                ->where('updated_at', '<', now()->subHours(48))
                ->count(),
            'pendingPickupRequests' => PickupRequest::where('status', 'pending')
                ->where('requested_at', '<', now()->subHours(24))
                ->count(),
            'deliveryExceptions' => (int) $shipmentCounts->exceptions,
        ];

        $trendMonths = collect(range(5, 0))
            ->map(fn (int $offset) => now()->copy()->startOfMonth()->subMonths($offset))
            ->values();

        $trendStart = $trendMonths->first()->copy()->startOfMonth();
        $monthlyRevenue = Payment::where('status', 'paid')
            ->where('created_at', '>=', $trendStart)
            ->selectRaw("strftime('%Y-%m', created_at) as month_key, SUM(amount) as total")
            ->groupByRaw("strftime('%Y-%m', created_at)")
            ->pluck('total', 'month_key');

        $revenueTrend = [
            'labels' => $trendMonths->map(fn (Carbon $month) => $month->format('M'))->all(),
            'data' => $trendMonths->map(fn (Carbon $month) => (float) ($monthlyRevenue[$month->format('Y-m')] ?? 0))->all(),
        ];

        $deliveryNotifications = Notification::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('metrics', 'recentShipments', 'recentPickups', 'priorityQueues', 'revenueTrend', 'notifications', 'slaBreaches', 'availableDrivers', 'abilities', 'deliveryNotifications'));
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

    public function assignDriver(Request $request)
    {
        abort_unless($request->user()->hasPermission('manage_drivers'), 403, 'You do not have permission to assign drivers.');

        $validated = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'driver_id' => 'required|exists:drivers,id',
            'remarks' => 'nullable|string|max:500',
        ]);

        $shipment = Shipment::with(['customer', 'driver.user'])->findOrFail($validated['shipment_id']);
        $previousDriverName = $shipment->driver?->user?->name;

        $shipment->update([
            'driver_id' => $validated['driver_id'],
        ]);

        $shipment->refresh()->load('driver.user');
        $newDriverName = $shipment->driver?->user?->name ?? 'Assigned Driver';
        $remarks = $validated['remarks']
            ?? ($previousDriverName
                ? "Shipment reassigned from {$previousDriverName} to {$newDriverName}."
                : "Shipment assigned to {$newDriverName}.");

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => 'driver_assigned',
            'remarks' => $remarks,
            'location' => 'Admin Control Tower',
            'updated_by' => $request->user()->id,
        ]);

        $customerUserId = $shipment->customer?->user_id;
        if ($customerUserId) {
            $this->notificationService->queueShipmentUpdate(
                $customerUserId,
                $shipment->id,
                'driver_assigned',
                "Driver updated for shipment {$shipment->tracking_id}. Assigned driver: {$newDriverName}."
            );
        }

        $driverUserId = $shipment->driver?->user_id;
        if ($driverUserId) {
            $this->notificationService->queueShipmentUpdate(
                $driverUserId,
                $shipment->id,
                'driver_assignment_notice',
                "You have been assigned shipment {$shipment->tracking_id}."
            );
        }

        return back()->with('success', "Driver assigned successfully for shipment {$shipment->tracking_id}.");
    }

    public function exportQueue(Request $request, string $queue, string $format)
    {
        if (!in_array($format, ['csv', 'pdf'], true)) {
            abort(404);
        }

        $requiredPermission = match ($queue) {
            'unassigned-shipments', 'delivery-exceptions' => 'manage_drivers',
            'overdue-invoices' => 'manage_invoices',
            'recent-pickups' => 'manage_pickup_requests',
            'recent-shipments' => 'view_tracking_logs',
            default => null,
        };

        abort_unless(
            $requiredPermission && $request->user()->hasPermission($requiredPermission),
            403,
            'You do not have permission to export this queue.'
        );

        [$title, $headers, $rows] = $this->buildQueueExportData($queue);
        $this->logExportAudit($request, $queue, $format, count($rows));

        if ($format === 'csv') {
            return $this->streamCsv("admin-{$queue}.csv", $headers, $rows);
        }

        $pdf = Pdf::loadView('exports.queue_pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now(),
        ]);

        return $pdf->download("admin-{$queue}.pdf");
    }

    private function logExportAudit(Request $request, string $queue, string $format, int $rowCount): void
    {
        Log::channel('export_audit')->info('dashboard_export', [
            'scope' => 'admin',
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

    private function buildQueueExportData(string $queue): array
    {
        return match ($queue) {
            'unassigned-shipments' => [
                'Admin Queue - Unassigned Shipments',
                ['Tracking ID', 'Customer', 'Service', 'Status', 'Created At'],
                Shipment::with('customer.user')
                    ->whereNull('driver_id')
                    ->where('status', '!=', 'delivered')
                    ->latest()
                    ->get()
                    ->map(fn (Shipment $shipment) => [
                        $shipment->tracking_id,
                        $shipment->customer?->user?->name ?? 'N/A',
                        strtoupper((string) $shipment->service_type),
                        strtoupper((string) $shipment->status),
                        optional($shipment->created_at)->format('Y-m-d H:i:s'),
                    ])->all(),
            ],
            'overdue-invoices' => [
                'Admin Queue - Overdue Invoices',
                ['Invoice Number', 'Customer', 'Amount', 'Status', 'Due Date'],
                Invoice::with('customer.user')
                    ->whereIn('status', ['issued', 'overdue'])
                    ->whereNotNull('due_date')
                    ->whereDate('due_date', '<', now()->toDateString())
                    ->orderBy('due_date')
                    ->get()
                    ->map(fn (Invoice $invoice) => [
                        $invoice->invoice_number,
                        $invoice->customer?->user?->name ?? 'N/A',
                        number_format((float) $invoice->total_amount, 2),
                        strtoupper((string) $invoice->status),
                        optional($invoice->due_date)->format('Y-m-d'),
                    ])->all(),
            ],
            'delivery-exceptions' => [
                'Admin Queue - Delivery Exceptions',
                ['Tracking ID', 'Customer', 'Driver', 'Status', 'Last Updated'],
                Shipment::with(['customer.user', 'driver.user'])
                    ->where('status', 'delivery_exception')
                    ->latest()
                    ->get()
                    ->map(fn (Shipment $shipment) => [
                        $shipment->tracking_id,
                        $shipment->customer?->user?->name ?? 'N/A',
                        $shipment->driver?->user?->name ?? 'N/A',
                        strtoupper((string) $shipment->status),
                        optional($shipment->updated_at)->format('Y-m-d H:i:s'),
                    ])->all(),
            ],
            'recent-shipments' => [
                'Admin Queue - Recent Shipments',
                ['Tracking ID', 'Customer', 'Driver', 'Status', 'Created At'],
                Shipment::with(['customer.user', 'driver.user'])
                    ->latest()
                    ->take(50)
                    ->get()
                    ->map(fn (Shipment $shipment) => [
                        $shipment->tracking_id,
                        $shipment->customer?->user?->name ?? 'N/A',
                        $shipment->driver?->user?->name ?? 'Unassigned',
                        strtoupper((string) $shipment->status),
                        optional($shipment->created_at)->format('Y-m-d H:i:s'),
                    ])->all(),
            ],
            'recent-pickups' => [
                'Admin Queue - Recent Pickup Requests',
                ['Pickup ID', 'Customer', 'Address', 'Status', 'Requested At'],
                PickupRequest::with('customer.user')
                    ->latest()
                    ->take(50)
                    ->get()
                    ->map(fn (PickupRequest $pickup) => [
                        (string) $pickup->id,
                        $pickup->customer?->user?->name ?? 'N/A',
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

    public function drivers() { return view('admin.drivers', ['drivers' => Driver::latest()->paginate(10)]); }
    public function vehicles() { return view('admin.vehicles', ['vehicles' => Vehicle::latest()->paginate(10)]); }
    public function warehouses() { return view('admin.warehouses', ['warehouses' => Warehouse::latest()->paginate(10)]); }
    public function hubs() { return view('admin.hubs', ['hubs' => Hub::latest()->paginate(10)]); }
    public function customers() { return view('admin.customers', ['customers' => Customer::latest()->paginate(10)]); }
    public function payments() { return view('admin.payments', ['payments' => Payment::latest()->paginate(10)]); }
    public function invoices() { return view('admin.invoices', ['invoices' => Invoice::latest()->paginate(10)]); }
    public function trackingLogs() { return view('admin.tracking_logs', ['trackingLogs' => TrackingLog::latest()->paginate(20)]); }
    public function pickupRequests() { return view('admin.pickup_requests', ['pickupRequests' => PickupRequest::latest()->paginate(20)]); }
    public function updatePickupStatus(PickupRequest $pickupRequest)
    {
        request()->validate(['status' => 'required|in:pending,approved,assigned,completed,rejected']);
        $pickupRequest->update(['status' => request('status')]);

        return back()->with('success', 'Pickup request status updated.');
    }
    public function reports() { return view('admin.reports'); }
    public function analytics() { return view('admin.analytics'); }
}
