<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Services\CargoBarcodeService;
use App\Services\BillingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Throwable;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly BillingService $billingService,
        private readonly CargoBarcodeService $barcodeService
    )
    {
    }

    public function index()
    {
        return view('admin.invoices', [
            'invoices' => Invoice::with(['customer.user', 'shipment'])->latest()->paginate(12),
        ]);
    }

    public function create()
    {
        return view('admin.invoices_create', [
            'customers' => Customer::with('user')->orderBy('id', 'desc')->take(100)->get(),
            'shipments' => Shipment::with(['customer.user', 'originHub', 'destinationHub'])->orderBy('id', 'desc')->take(100)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipment_id' => 'nullable|exists:shipments,id',
            'taxable_amount' => 'nullable|numeric|min:0',
            'gst_percent' => 'required|numeric|min:0|max:50',
            'freight_amount' => 'nullable|numeric|min:0',
            'fuel_surcharge' => 'nullable|numeric|min:0',
            'handling_charges' => 'nullable|numeric|min:0',
            'insurance_charges' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'invoice_type' => 'required|string|max:50',
            'payment_terms' => 'nullable|string|max:120',
            'place_of_supply' => 'nullable|string|max:120',
            'billing_address' => 'nullable|string|max:1000',
            'consignee_name' => 'nullable|string|max:120',
            'consignee_address' => 'nullable|string|max:1000',
            'sac_code' => 'nullable|string|max:16',
            'notes' => 'nullable|string|max:2000',
            'status' => 'required|in:draft,issued,paid,overdue,cancelled',
        ]);

        $freight = (float) ($validated['freight_amount'] ?? 0);
        $fuel = (float) ($validated['fuel_surcharge'] ?? 0);
        $handling = (float) ($validated['handling_charges'] ?? 0);
        $insurance = (float) ($validated['insurance_charges'] ?? 0);
        $discount = (float) ($validated['discount_amount'] ?? 0);

        $computedTaxable = max($freight + $fuel + $handling + $insurance - $discount, 0);
        $taxableAmount = array_key_exists('taxable_amount', $validated) && $validated['taxable_amount'] !== null
            ? (float) $validated['taxable_amount']
            : $computedTaxable;

        if ($taxableAmount <= 0) {
            return back()->withErrors([
                'taxable_amount' => 'Provide a taxable amount or line-item charges greater than zero.',
            ])->withInput();
        }

        $calc = $this->billingService->calculateGstInvoice($taxableAmount, (float) $validated['gst_percent']);

        $nextId = str_pad((string) (Invoice::count() + 1), 4, '0', STR_PAD_LEFT);

        Invoice::create([
            'customer_id' => $validated['customer_id'],
            'shipment_id' => $validated['shipment_id'] ?? null,
            'invoice_number' => 'AGC-INV-' . $nextId,
            'invoice_type' => $validated['invoice_type'],
            'taxable_amount' => $calc['taxable_amount'],
            'gst_percent' => $calc['gst_percent'],
            'gst_amount' => $calc['gst_amount'],
            'total_amount' => $calc['total_amount'],
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? null,
            'payment_terms' => $validated['payment_terms'] ?? null,
            'place_of_supply' => $validated['place_of_supply'] ?? null,
            'billing_address' => $validated['billing_address'] ?? null,
            'consignee_name' => $validated['consignee_name'] ?? null,
            'consignee_address' => $validated['consignee_address'] ?? null,
            'sac_code' => $validated['sac_code'] ?? null,
            'freight_amount' => $freight,
            'fuel_surcharge' => $fuel,
            'handling_charges' => $handling,
            'insurance_charges' => $insurance,
            'discount_amount' => $discount,
            'notes' => $validated['notes'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.invoices')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        return view('admin.invoices_show', [
            'invoice' => $invoice->load(['customer.user', 'shipment.originHub', 'shipment.destinationHub', 'shipment.vehicle']),
            'barcodePayload' => $invoice->shipment ? $this->barcodeService->buildPayload($invoice->shipment->tracking_id) : null,
            'barcodeSvg' => $invoice->shipment ? $this->barcodeService->renderSvg($this->barcodeService->buildPayload($invoice->shipment->tracking_id), 56) : null,
        ]);
    }

    public function download(Invoice $invoice)
    {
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

    public function updateStatus(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,issued,paid,overdue,cancelled',
        ]);

        $invoice->update(['status' => $validated['status']]);

        return back()->with('success', 'Invoice status updated.');
    }
}
