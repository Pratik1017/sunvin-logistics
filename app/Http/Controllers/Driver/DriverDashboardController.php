<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DeliveryProof;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingLog;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DriverDashboardController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService
    )
    {
    }

    public function index(Request $request)
    {
        $driverId = $this->resolveDriverId($request);
        $context = $this->buildDriverContext($driverId, (int) $request->user()->id);

        return view('driver.dashboard', $context);
    }

    public function assignments(Request $request)
    {
        $driverId = $this->resolveDriverId($request);
        $statusFilter = $this->normalizeStatusFilter($request->query('status'));
        $context = $this->buildDriverContext($driverId, (int) $request->user()->id);

        $assigned = $this->buildAssignedQuery($driverId, $statusFilter)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('driver.assignments', array_merge($context, [
            'assigned' => $assigned,
            'statusFilter' => $statusFilter,
        ]));
    }

    public function statusPage(Request $request)
    {
        $driverId = $this->resolveDriverId($request);
        $statusFilter = $this->normalizeStatusFilter($request->query('status'));
        $context = $this->buildDriverContext($driverId, (int) $request->user()->id);

        $statusShipments = $this->buildAssignedQuery($driverId, $statusFilter)
            ->where('status', '!=', 'delivered')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('driver.status-updates', array_merge($context, [
            'statusShipments' => $statusShipments,
            'statusFilter' => $statusFilter,
        ]));
    }

    public function exceptionsPage(Request $request)
    {
        $driverId = $this->resolveDriverId($request);
        $context = $this->buildDriverContext($driverId, (int) $request->user()->id);

        $exceptionTargets = Shipment::with('deliveryProof')
            ->where('driver_id', $driverId)
            ->whereIn('status', ['picked_up', 'in_transit', 'at_destination_hub', 'out_for_delivery', 'delivery_exception'])
            ->latest()
            ->paginate(10);

        $openExceptions = Shipment::where('driver_id', $driverId)
            ->where('status', 'delivery_exception')
            ->latest()
            ->take(6)
            ->get();

        return view('driver.exceptions', array_merge($context, [
            'exceptionTargets' => $exceptionTargets,
            'openExceptions' => $openExceptions,
        ]));
    }

    public function proofsPage(Request $request)
    {
        $driverId = $this->resolveDriverId($request);
        $context = $this->buildDriverContext($driverId, (int) $request->user()->id);

        $proofShipments = Shipment::with('deliveryProof')
            ->where('driver_id', $driverId)
            ->latest()
            ->paginate(10);

        $proofPendingShipments = Shipment::with('deliveryProof')
            ->where('driver_id', $driverId)
            ->where('status', 'delivered')
            ->whereDoesntHave('deliveryProof', function ($query) {
                $query->whereNotNull('photo_path');
            })
            ->latest()
            ->take(10)
            ->get();

        return view('driver.proofs', array_merge($context, [
            'proofShipments' => $proofShipments,
            'proofPendingShipments' => $proofPendingShipments,
        ]));
    }

    private function resolveDriverId(Request $request): int
    {
        $driverId = $request->user()->driver?->id;
        abort_unless($driverId, 403, 'Driver profile not found for this account.');

        return (int) $driverId;
    }

    private function normalizeStatusFilter(?string $statusFilter): string
    {
        $validFilters = ['all', 'booked', 'picked_up', 'in_transit', 'at_destination_hub', 'out_for_delivery', 'delivery_exception', 'delivered'];
        if (!in_array($statusFilter, $validFilters, true)) {
            return 'all';
        }

        return $statusFilter;
    }

    private function buildAssignedQuery(int $driverId, string $statusFilter)
    {
        $query = Shipment::with('deliveryProof')->where('driver_id', $driverId);

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return $query;
    }

    private function buildDriverContext(int $driverId, int $userId): array
    {
        // Consolidate all shipment counts and SLA breaches into a single query
        $counts = Shipment::where('driver_id', $driverId)
            ->selectRaw("
                COUNT(*) as assigned_total,
                SUM(CASE WHEN status IN ('picked_up','in_transit','at_destination_hub','out_for_delivery') THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'delivery_exception' THEN 1 ELSE 0 END) as exceptions_open,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status IN ('at_destination_hub','out_for_delivery') THEN 1 ELSE 0 END) as next_stops,
                SUM(CASE WHEN status = 'out_for_delivery' AND updated_at < datetime('now', '-8 hours') THEN 1 ELSE 0 END) as long_out_for_delivery,
                SUM(CASE WHEN status = 'in_transit' AND updated_at < datetime('now', '-48 hours') THEN 1 ELSE 0 END) as long_in_transit
            ")->first();

        // Count proof pending - can be optimized with a NOT EXISTS subquery
        $proofPending = Shipment::where('shipments.driver_id', $driverId)
            ->where('shipments.status', 'delivered')
            ->leftJoin('delivery_proofs', 'shipments.id', '=', 'delivery_proofs.shipment_id')
            ->whereNull('delivery_proofs.photo_path')
            ->distinct()
            ->count('shipments.id');

        $summary = [
            'assigned_total' => (int) $counts->assigned_total,
            'in_progress' => (int) $counts->in_progress,
            'exceptions_open' => (int) $counts->exceptions_open,
            'delivered' => (int) $counts->delivered,
            'proof_pending' => $proofPending,
        ];

        $nextStopsCount = (int) $counts->next_stops;

        $notifications = [
            [
                'level' => $summary['in_progress'] > 0 ? 'info' : 'success',
                'message' => $summary['in_progress'] > 0
                    ? $summary['in_progress'] . ' shipments are currently in progress.'
                    : 'No shipments are currently in progress.',
            ],
            [
                'level' => $summary['proof_pending'] > 0 ? 'warning' : 'success',
                'message' => $summary['proof_pending'] > 0
                    ? $summary['proof_pending'] . ' delivered shipments need proof photo upload.'
                    : 'All delivered shipments have proof photos.',
            ],
            [
                'level' => $summary['exceptions_open'] > 0 ? 'warning' : 'success',
                'message' => $summary['exceptions_open'] > 0
                    ? $summary['exceptions_open'] . ' shipments are flagged with delivery exceptions.'
                    : 'No delivery exceptions are open right now.',
            ],
            [
                'level' => 'info',
                'message' => $nextStopsCount > 0
                    ? 'You have ' . $nextStopsCount . ' immediate delivery stops queued.'
                    : 'No immediate next stops at this moment.',
            ],
        ];

        $slaBreaches = [
            'longOutForDelivery' => (int) ($counts->long_out_for_delivery ?? 0),
            'longInTransit' => (int) ($counts->long_in_transit ?? 0),
            'exceptionsOpen' => $summary['exceptions_open'],
            'proofPending' => $summary['proof_pending'],
        ];

        $statusOptions = [
            'picked_up' => 'Picked Up',
            'in_transit' => 'In Transit',
            'at_destination_hub' => 'At Destination Hub',
            'out_for_delivery' => 'Out For Delivery',
            'delivery_exception' => 'Delivery Exception',
        ];

        $exceptionOptions = [
            'customer_unavailable' => 'Customer Unavailable',
            'address_issue' => 'Address Issue',
            'receiver_refused' => 'Receiver Refused',
            'vehicle_breakdown' => 'Vehicle Breakdown',
            'weather_delay' => 'Weather Delay',
        ];

        $deliveryNotifications = Notification::query()
            ->where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get();

        return [
            'summary' => $summary,
            'statusOptions' => $statusOptions,
            'exceptionOptions' => $exceptionOptions,
            'notifications' => $notifications,
            'deliveryNotifications' => $deliveryNotifications,
            'slaBreaches' => $slaBreaches,
        ];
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

    public function exportDashboardQueue(Request $request, string $queue, string $format)
    {
        if (!in_array($format, ['csv', 'pdf'], true)) {
            abort(404);
        }

        $driverId = $request->user()->driver?->id;
        abort_unless($driverId, 403, 'Driver profile not found for this account.');

        [$title, $headers, $rows] = $this->buildDashboardQueueExport($driverId, $queue, $request);
        $this->logExportAudit($request, $queue, $format, count($rows));

        if ($format === 'csv') {
            return $this->streamCsv("driver-{$queue}.csv", $headers, $rows);
        }

        $pdf = Pdf::loadView('exports.queue_pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now(),
        ]);

        return $pdf->download("driver-{$queue}.pdf");
    }

    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'status' => 'required|in:picked_up,in_transit,at_destination_hub,out_for_delivery',
            'remarks' => 'nullable|string|max:500',
        ]);

        $driver = $request->user()->driver;
        $shipment = Shipment::where('id', $validated['shipment_id'])
            ->where('driver_id', $driver->id)
            ->firstOrFail();

        $shipment->update([
            'status' => $validated['status'],
        ]);

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? 'Shipment status updated by driver.',
            'location' => 'Driver Update',
            'updated_by' => $request->user()->id,
        ]);

        return back()->with('success', "Shipment {$shipment->tracking_id} status updated to {$validated['status']}.");
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'shipment_ids' => 'required|array|min:1',
            'shipment_ids.*' => 'integer|exists:shipments,id',
            'status' => 'required|in:picked_up,in_transit,at_destination_hub,out_for_delivery',
            'remarks' => 'nullable|string|max:500',
        ]);

        $driver = $request->user()->driver;
        $shipments = Shipment::where('driver_id', $driver->id)
            ->whereIn('id', $validated['shipment_ids'])
            ->get();

        DB::transaction(function () use ($shipments, $validated, $request) {
            foreach ($shipments as $shipment) {
                $shipment->update(['status' => $validated['status']]);

                TrackingLog::create([
                    'shipment_id' => $shipment->id,
                    'status' => $validated['status'],
                    'remarks' => $validated['remarks'] ?? 'Bulk status update by driver.',
                    'location' => 'Driver Bulk Update',
                    'updated_by' => $request->user()->id,
                ]);
            }
        });

        return back()->with('success', 'Bulk status update completed for ' . $shipments->count() . ' shipments.');
    }

    public function bulkReportException(Request $request)
    {
        $validated = $request->validate([
            'shipment_ids' => 'required|array|min:1',
            'shipment_ids.*' => 'integer|exists:shipments,id',
            'exception_type' => 'required|in:customer_unavailable,address_issue,receiver_refused,vehicle_breakdown,weather_delay',
            'notes' => 'nullable|string|max:500',
        ]);

        $driver = $request->user()->driver;
        $shipments = Shipment::with('customer')
            ->where('driver_id', $driver->id)
            ->whereIn('id', $validated['shipment_ids'])
            ->get();

        DB::transaction(function () use ($shipments, $validated, $request) {
            foreach ($shipments as $shipment) {
                $shipment->update(['status' => 'delivery_exception']);

                $remarks = 'Delivery exception: ' . str_replace('_', ' ', $validated['exception_type']);
                if (!empty($validated['notes'])) {
                    $remarks .= '. Notes: ' . $validated['notes'];
                }

                TrackingLog::create([
                    'shipment_id' => $shipment->id,
                    'status' => 'delivery_exception',
                    'remarks' => $remarks,
                    'location' => 'Driver Bulk Exception Report',
                    'updated_by' => $request->user()->id,
                ]);

                $customerUserId = $shipment->customer?->user_id;
                if ($customerUserId) {
                    $this->notificationService->queueShipmentUpdate(
                        $customerUserId,
                        $shipment->id,
                        'delivery_exception',
                        "Shipment {$shipment->tracking_id} has a delivery exception: " . str_replace('_', ' ', $validated['exception_type'])
                    );
                }
            }
        });

        return back()->with('success', 'Bulk exception report completed for ' . $shipments->count() . ' shipments.');
    }

    public function bulkUpdateProofNotes(Request $request)
    {
        $validated = $request->validate([
            'shipment_ids' => 'required|array|min:1',
            'shipment_ids.*' => 'integer|exists:shipments,id',
            'notes' => 'required|string|max:500',
        ]);

        $driver = $request->user()->driver;

        $updated = DeliveryProof::where('driver_id', $driver->id)
            ->whereIn('shipment_id', $validated['shipment_ids'])
            ->whereNotNull('photo_path')
            ->update(['notes' => $validated['notes']]);

        return back()->with('success', "Bulk proof notes updated for {$updated} shipments.");
    }

    public function uploadDeliveryProof(Request $request)
    {
        $validated = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'photo' => 'required|image|max:4096',
            'notes' => 'nullable|string|max:500',
        ]);

        $driver = $request->user()->driver;

        $shipment = Shipment::where('id', $validated['shipment_id'])
            ->where('driver_id', $driver->id)
            ->firstOrFail();

        if ($shipment->status === 'delivered' && $shipment->deliveryProof?->photo_path) {
            return back()->withErrors([
                'photo' => 'Delivery proof already uploaded for this shipment.',
            ]);
        }

        $path = $request->file('photo')->store('delivery-proofs', 'public');

        DeliveryProof::updateOrCreate(
            ['shipment_id' => $validated['shipment_id'], 'driver_id' => $driver->id],
            [
                'photo_path' => $path,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        $shipment->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => 'delivered',
            'remarks' => $validated['notes']
                ? 'Delivery completed with photo proof. Notes: ' . $validated['notes']
                : 'Delivery completed with photo proof uploaded by driver.',
            'location' => 'Final Delivery Point',
            'updated_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Delivery proof uploaded. Shipment marked as delivered successfully.');
    }

    public function reportDeliveryException(Request $request)
    {
        $validated = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'exception_type' => 'required|in:customer_unavailable,address_issue,receiver_refused,vehicle_breakdown,weather_delay',
            'notes' => 'nullable|string|max:500',
        ]);

        $driver = $request->user()->driver;
        $shipment = Shipment::where('id', $validated['shipment_id'])
            ->where('driver_id', $driver->id)
            ->firstOrFail();

        $shipment->update(['status' => 'delivery_exception']);

        $remarks = 'Delivery exception: ' . str_replace('_', ' ', $validated['exception_type']);
        if (!empty($validated['notes'])) {
            $remarks .= '. Notes: ' . $validated['notes'];
        }

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => 'delivery_exception',
            'remarks' => $remarks,
            'location' => 'Driver Exception Report',
            'updated_by' => $request->user()->id,
        ]);

        $customerUserId = $shipment->customer?->user_id;
        if ($customerUserId) {
            $this->notificationService->queueShipmentUpdate(
                $customerUserId,
                $shipment->id,
                'delivery_exception',
                "Shipment {$shipment->tracking_id} has a delivery exception: " . str_replace('_', ' ', $validated['exception_type'])
            );
        }

        return back()->with('success', 'Delivery exception reported and customer notified.');
    }

    private function buildDashboardQueueExport(int $driverId, string $queue, Request $request): array
    {
        return match ($queue) {
            'assignments' => [
                'Driver Queue - Assignments',
                ['Tracking ID', 'Status', 'Receiver', 'Phone', 'Proof Uploaded'],
                $this->buildAssignmentsRows($driverId, $request->query('status')),
            ],
            'next-stops' => [
                'Driver Queue - Next Stops',
                ['Tracking ID', 'Status', 'Receiver', 'Delivery Address'],
                Shipment::where('driver_id', $driverId)
                    ->whereIn('status', ['at_destination_hub', 'out_for_delivery'])
                    ->latest()
                    ->take(100)
                    ->get()
                    ->map(fn (Shipment $shipment) => [
                        $shipment->tracking_id,
                        strtoupper((string) $shipment->status),
                        $shipment->receiver_name,
                        $shipment->delivery_address,
                    ])->all(),
            ],
            'proof-pending' => [
                'Driver Queue - Delivered Without Proof',
                ['Tracking ID', 'Receiver', 'Delivered At', 'Delivery Address'],
                Shipment::with('deliveryProof')
                    ->where('driver_id', $driverId)
                    ->where('status', 'delivered')
                    ->whereDoesntHave('deliveryProof', function ($query) {
                        $query->whereNotNull('photo_path');
                    })
                    ->latest()
                    ->get()
                    ->map(fn (Shipment $shipment) => [
                        $shipment->tracking_id,
                        $shipment->receiver_name,
                        optional($shipment->delivered_at)->format('Y-m-d H:i:s'),
                        $shipment->delivery_address,
                    ])->all(),
            ],
            default => abort(404),
        };
    }

    private function buildAssignmentsRows(int $driverId, ?string $statusFilter): array
    {
        $validFilters = ['all', 'booked', 'picked_up', 'in_transit', 'at_destination_hub', 'out_for_delivery', 'delivery_exception', 'delivered'];
        if (!in_array($statusFilter, $validFilters, true)) {
            $statusFilter = 'all';
        }

        $query = Shipment::with('deliveryProof')->where('driver_id', $driverId);
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return $query
            ->latest()
            ->take(200)
            ->get()
            ->map(fn (Shipment $shipment) => [
                $shipment->tracking_id,
                strtoupper((string) $shipment->status),
                $shipment->receiver_name,
                $shipment->receiver_phone,
                $shipment->deliveryProof?->photo_path ? 'YES' : 'NO',
            ])->all();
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
            'scope' => 'driver',
            'user_id' => $request->user()?->id,
            'user_role' => $request->user()?->role,
            'queue' => $queue,
            'format' => $format,
            'row_count' => $rowCount,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status_filter' => $request->query('status'),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
