<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LorryReceipt;
use App\Services\CargoBarcodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Throwable;

class LorryReceiptController extends Controller
{
    public function __construct(
        private readonly CargoBarcodeService $barcodeService
    ) {
    }

    /**
     * List all LRs with search, filter, pagination.
     */
    public function index(Request $request)
    {
        $query = LorryReceipt::query()->latest();

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('lr_number', 'like', "%{$search}%")
                  ->orWhere('consignor_name', 'like', "%{$search}%")
                  ->orWhere('consignee_name', 'like', "%{$search}%")
                  ->orWhere('consignor_phone', 'like', "%{$search}%")
                  ->orWhere('consignee_phone', 'like', "%{$search}%")
                  ->orWhere('vehicle_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by payment mode
        if ($paymentMode = $request->input('payment_mode')) {
            $query->where('payment_mode', $paymentMode);
        }

        // Date range filter
        if ($from = $request->input('date_from')) {
            $query->whereDate('lr_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('lr_date', '<=', $to);
        }

        return view('admin.lorry_receipts', [
            'lorryReceipts' => $query->paginate(15)->withQueryString(),
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.lorry_receipts_create', [
            'nextLrNumber' => LorryReceipt::generateLrNumber(),
        ]);
    }

    /**
     * Store a new LR.
     */
    public function store(Request $request)
    {
        $validated = $this->validateLr($request);

        $validated['lr_number'] = LorryReceipt::generateLrNumber();
        $validated['created_by'] = auth()->id();

        // Calculate GST and total
        $this->calculateTotals($validated);

        $lr = LorryReceipt::create($validated);

        return redirect()->route('admin.lorry_receipts.show', $lr)
            ->with('success', "Lorry Receipt {$lr->lr_number} created successfully.");
    }

    /**
     * View LR detail / print preview.
     */
    public function show(LorryReceipt $lorryReceipt)
    {
        $barcodePayload = $this->barcodeService->buildPayload($lorryReceipt->lr_number);
        $barcodeSvg = $this->barcodeService->renderSvg($barcodePayload, 56);

        return view('admin.lorry_receipts_show', [
            'lr' => $lorryReceipt,
            'barcodePayload' => $barcodePayload,
            'barcodeSvg' => $barcodeSvg,
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(LorryReceipt $lorryReceipt)
    {
        return view('admin.lorry_receipts_edit', [
            'lr' => $lorryReceipt,
        ]);
    }

    /**
     * Update an existing LR.
     */
    public function update(Request $request, LorryReceipt $lorryReceipt)
    {
        $validated = $this->validateLr($request);
        $this->calculateTotals($validated);

        $lorryReceipt->update($validated);

        return redirect()->route('admin.lorry_receipts.show', $lorryReceipt)
            ->with('success', "Lorry Receipt {$lorryReceipt->lr_number} updated successfully.");
    }

    /**
     * Download LR as PDF.
     */
    public function download(LorryReceipt $lorryReceipt)
    {
        $barcodePayload = $this->barcodeService->buildPayload($lorryReceipt->lr_number);
        $barcodeSvg = $this->barcodeService->renderSvg($barcodePayload);
        $barcodeDataUri = 'data:image/svg+xml;base64,' . base64_encode($barcodeSvg);

        $logoSvgPath = resource_path('images/logo-for-pdf.svg');
        $logoSvg = is_file($logoSvgPath) ? file_get_contents($logoSvgPath) : null;
        $logoDataUri = $logoSvg ? 'data:image/svg+xml;base64,' . base64_encode($logoSvg) : null;

        $viewData = [
            'lr' => $lorryReceipt,
            'barcodePayload' => $barcodePayload,
            'barcodeSvg' => $barcodeSvg,
            'barcodeDataUri' => $barcodeDataUri,
            'logoDataUri' => $logoDataUri,
        ];

        try {
            $pdf = Pdf::loadView('admin.lorry_receipt_pdf', $viewData)
                ->setPaper('a4', 'portrait');

            return $pdf->download("LR-{$lorryReceipt->lr_number}.pdf");
        } catch (Throwable $e) {
            if (str_contains(strtolower($e->getMessage()), 'gd extension')) {
                return response(view('admin.lorry_receipt_pdf', $viewData)->render(), 200, [
                    'Content-Type' => 'text/html; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="LR-' . $lorryReceipt->lr_number . '.html"',
                ]);
            }

            throw $e;
        }
    }

    /**
     * Duplicate an existing LR.
     */
    public function duplicate(LorryReceipt $lorryReceipt)
    {
        $data = $lorryReceipt->replicate()->toArray();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        $data['lr_number'] = LorryReceipt::generateLrNumber();
        $data['lr_date'] = now()->toDateString();
        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();

        $newLr = LorryReceipt::create($data);

        return redirect()->route('admin.lorry_receipts.edit', $newLr)
            ->with('success', "Lorry Receipt duplicated as {$newLr->lr_number}.");
    }

    /**
     * AJAX auto-save draft.
     */
    public function autosave(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|exists:lorry_receipts,id',
            'consignor_name' => 'nullable|string|max:255',
            'consignor_address' => 'nullable|string|max:2000',
            'consignor_phone' => 'nullable|string|max:20',
            'consignor_gst' => 'nullable|string|max:20',
            'consignee_name' => 'nullable|string|max:255',
            'consignee_address' => 'nullable|string|max:2000',
            'consignee_phone' => 'nullable|string|max:20',
            'consignee_gst' => 'nullable|string|max:20',
            'origin' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'description_of_goods' => 'nullable|string|max:2000',
            'remarks' => 'nullable|string|max:2000',
        ]);

        if (!empty($validated['id'])) {
            $lr = LorryReceipt::findOrFail($validated['id']);
            $lr->update(array_filter($validated, fn ($v) => $v !== null));
        } else {
            $validated['lr_number'] = LorryReceipt::generateLrNumber();
            $validated['lr_date'] = now()->toDateString();
            $validated['status'] = 'draft';
            $validated['created_by'] = auth()->id();
            // Fill required fields with placeholders for draft
            $validated['consignor_name'] = $validated['consignor_name'] ?? 'Draft';
            $validated['consignor_address'] = $validated['consignor_address'] ?? 'Draft';
            $validated['consignee_name'] = $validated['consignee_name'] ?? 'Draft';
            $validated['consignee_address'] = $validated['consignee_address'] ?? 'Draft';
            $validated['origin'] = $validated['origin'] ?? '';
            $validated['destination'] = $validated['destination'] ?? '';
            $validated['no_of_packages'] = 1;
            $validated['description_of_goods'] = $validated['description_of_goods'] ?? 'Draft';
            $validated['actual_weight_kg'] = 0;
            $validated['freight_charges'] = 0;
            $validated['total_amount'] = 0;
            $lr = LorryReceipt::create($validated);
        }

        return response()->json([
            'success' => true,
            'id' => $lr->id,
            'lr_number' => $lr->lr_number,
            'message' => 'Draft saved.',
        ]);
    }

    /**
     * Delete an LR.
     */
    public function destroy(LorryReceipt $lorryReceipt)
    {
        $lrNumber = $lorryReceipt->lr_number;
        $lorryReceipt->delete();

        return redirect()->route('admin.lorry_receipts.index')
            ->with('success', "Lorry Receipt {$lrNumber} deleted successfully.");
    }

    /**
     * Validate LR form data.
     */
    private function validateLr(Request $request): array
    {
        return $request->validate([
            'lr_date' => 'nullable|date',
            'status' => 'required|in:draft,final,cancelled',
            'customer_ref_no' => 'nullable|string|max:255',
            'issuing_branch' => 'nullable|string|max:255',
            'booked_at_risk' => 'nullable|in:owner_risk,carrier_risk',
            'consignor_name' => 'nullable|string|max:255',
            'consignor_address' => 'nullable|string|max:2000',
            'consignor_phone' => 'nullable|string|max:20',
            'consignor_gst' => 'nullable|string|max:20',
            'consignee_name' => 'nullable|string|max:255',
            'consignee_address' => 'nullable|string|max:2000',
            'consignee_phone' => 'nullable|string|max:20',
            'consignee_gst' => 'nullable|string|max:20',
            'origin' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'vehicle_number' => 'nullable|string|max:20',
            'vehicle_type' => 'nullable|string|max:50',
            'driver_name' => 'nullable|string|max:255',
            'driver_phone' => 'nullable|string|max:20',
            'expected_collection_date' => 'nullable|date',
            'expected_delivery_date' => 'nullable|date',
            'vehicle_in_origin' => 'nullable|date',
            'vehicle_out_origin' => 'nullable|date',
            'vehicle_in_destination' => 'nullable|date',
            'vehicle_out_destination' => 'nullable|date',
            'no_of_packages' => 'nullable|integer|min:1',
            'package_type' => 'nullable|string|max:30',
            'length_cm' => 'nullable|numeric|min:0',
            'width_cm' => 'nullable|numeric|min:0',
            'height_cm' => 'nullable|numeric|min:0',
            'volume_cbm' => 'nullable|numeric|min:0',
            'description_of_goods' => 'nullable|string|max:2000',
            'actual_weight_kg' => 'nullable|numeric|min:0.01',
            'charged_weight_kg' => 'nullable|numeric|min:0',
            'invoice_number' => 'nullable|string|max:255',
            'invoice_value' => 'nullable|numeric|min:0',
            'freight_charges' => 'nullable|numeric|min:0',
            'surcharges' => 'nullable|numeric|min:0',
            'gst_percent' => 'nullable|numeric|min:0|max:50',
            'payment_mode' => 'nullable|in:paid,to_pay,to_be_billed',
            'delivery_type' => 'nullable|in:door_delivery,godown_delivery',
            'shipment_type' => 'nullable|in:FTL,PTL',
            'gst_payable_by' => 'nullable|in:consignor,consignee,transport',
            'billing_type' => 'nullable|string|max:20',
            'movement_type' => 'nullable|in:INBOUND,OUTBOUND',
            'service_type' => 'nullable|in:NORMAL,EXPRESS',
            'e_way_bill_no' => 'nullable|string|max:255',
            'e_way_bill_date' => 'nullable|date',
            'e_way_bill_expiry' => 'nullable|date',
            'remarks' => 'nullable|string|max:2000',
        ]);
    }

    /**
     * Calculate GST amount and total.
     */
    private function calculateTotals(array &$data): void
    {
        $freight = (float) ($data['freight_charges'] ?? 0);
        $surcharges = (float) ($data['surcharges'] ?? 0);
        $gstPercent = (float) ($data['gst_percent'] ?? 0);

        $subtotal = $freight + $surcharges;
        $gstAmount = round($subtotal * $gstPercent / 100, 2);
        $total = round($subtotal + $gstAmount, 2);

        $data['gst_amount'] = $gstAmount;
        $data['total_amount'] = $total;
    }
}

