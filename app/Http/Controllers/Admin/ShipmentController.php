<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingLog;
use App\Services\CargoBarcodeService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly CargoBarcodeService $barcodeService
    )
    {
    }

    public function index()
    {
        return view('admin.shipments.index', ['shipments' => Shipment::with(['customer.user', 'driver.user', 'originHub', 'destinationHub'])->latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.shipments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tracking_id' => 'required|string|max:20|unique:shipments,tracking_id',
            'status' => 'required|string|max:50',
            'service_type' => 'required|string|max:50',
        ]);

        Shipment::create($request->all());
        return redirect()->route('admin.shipments.index')->with('success', 'Shipment created.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['originHub', 'destinationHub', 'driver.user', 'vehicle', 'deliveryProof']);
        $barcodePayload = $this->barcodeService->buildPayload($shipment->tracking_id);

        return view('admin.shipments.show', [
            'shipment' => $shipment,
            'barcodePayload' => $barcodePayload,
            'barcodeSvg' => $this->barcodeService->renderSvg($barcodePayload, 56),
        ]);
    }

    public function edit(Shipment $shipment)
    {
        return view('admin.shipments.edit', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|string|max:50',
            'remarks' => 'nullable|string|max:500',
        ]);

        $shipment->update(['status' => $validated['status']]);

        TrackingLog::create([
            'shipment_id' => $shipment->id,
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
            'location' => 'Operations Desk',
            'updated_by' => $request->user()->id,
        ]);

        $customerUserId = $shipment->customer?->user_id;
        if ($customerUserId) {
            $this->notificationService->queueShipmentUpdate(
                $customerUserId,
                $shipment->id,
                $validated['status'],
                "Shipment {$shipment->tracking_id} status changed to {$validated['status']}"
            );
        }

        return redirect()->route('admin.shipments.show', $shipment)->with('success', 'Shipment status updated.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('admin.shipments.index')->with('success', 'Shipment deleted.');
    }
}
