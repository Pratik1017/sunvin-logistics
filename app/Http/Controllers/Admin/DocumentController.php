<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

class DocumentController extends Controller
{
    public function index()
    {
        return view('admin.documents.index', [
            'featureCatalog' => $this->featureCatalog(),
        ]);
    }

    public function generateQuotation(Request $request)
    {
        $validated = $request->validate([
            'quote_number' => 'nullable|string|max:40',
            'company_name' => 'required|string|max:180',
            'attention_name' => 'required|string|max:120',
            'client_email' => 'nullable|email|max:120',
            'client_phone' => 'nullable|string|max:25',
            'service_type' => 'required|string|max:80',
            'origin' => 'required|string|max:120',
            'destination' => 'required|string|max:120',
            'cargo_type' => 'required|string|max:120',
            'estimated_weight_kg' => 'required|numeric|min:0',
            'estimated_volume_cft' => 'nullable|numeric|min:0',
            'monthly_volume' => 'nullable|string|max:120',
            'valid_until' => 'required|date',
            'base_freight' => 'required|numeric|min:0',
            'fuel_surcharge' => 'nullable|numeric|min:0',
            'handling_charges' => 'nullable|numeric|min:0',
            'other_charges' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'gst_percent' => 'nullable|numeric|min:0|max:28',
            'payment_terms' => 'nullable|string|max:250',
            'transit_commitment' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:1200',
            'features' => 'nullable|array',
            'features.*' => 'string|max:120',
        ]);

        $document = $this->buildQuotationDocument($validated, $request->user()?->name ?? 'System');
        $token = $this->storeDocumentToken($request, 'quotation', $document);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Quotation prepared successfully. Click download to get the PDF.')
            ->with('generated_documents', [
                ['label' => 'Quotation PDF', 'route' => route('admin.documents.quotation.download', ['token' => $token])],
            ]);
    }

    public function downloadQuotation(Request $request, string $token)
    {
        $document = $this->pullDocumentFromToken($request, 'quotation', $token);
        abort_unless($document !== null, 404, 'Quotation not found or expired. Please generate again.');

        try {
            $pdf = Pdf::loadView('admin.documents.quotation_pdf', [
                'doc' => $document,
            ]);

            return $pdf->download('quotation-' . ($document['quote_number'] ?? now()->format('YmdHis')) . '.pdf');
        } catch (Throwable $exception) {
            $message = str_contains(strtolower($exception->getMessage()), 'gd extension')
                ? 'PDF rendering needs imaging support on server. Please enable PHP GD extension or contact admin.'
                : 'Unable to render quotation PDF right now. Please try again.';

            return redirect()->route('admin.documents.index')->withErrors(['pdf' => $message]);
        }
    }

    public function generateNotice(Request $request)
    {
        $validated = $request->validate([
            'notice_number' => 'nullable|string|max:40',
            'title' => 'required|string|max:180',
            'notice_to' => 'required|string|max:160',
            'department' => 'nullable|string|max:120',
            'effective_date' => 'required|date',
            'reference' => 'nullable|string|max:120',
            'priority' => 'required|in:Normal,Important,Urgent',
            'body' => 'required|string|max:3000',
            'key_points' => 'nullable|string|max:2000',
            'signatory_name' => 'required|string|max:120',
            'signatory_designation' => 'required|string|max:120',
            'copy_to' => 'nullable|string|max:300',
        ]);

        $document = $this->buildNoticeDocument($validated, $request->user()?->name ?? 'System');
        $token = $this->storeDocumentToken($request, 'notice', $document);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Letterhead notice prepared successfully. Click download to get the PDF.')
            ->with('generated_documents', [
                ['label' => 'Notice Letterhead PDF', 'route' => route('admin.documents.notice.download', ['token' => $token])],
            ]);
    }

    public function downloadNotice(Request $request, string $token)
    {
        $document = $this->pullDocumentFromToken($request, 'notice', $token);
        abort_unless($document !== null, 404, 'Notice not found or expired. Please generate again.');

        try {
            $pdf = Pdf::loadView('admin.documents.notice_pdf', [
                'doc' => $document,
            ]);

            return $pdf->download('notice-' . ($document['notice_number'] ?? now()->format('YmdHis')) . '.pdf');
        } catch (Throwable $exception) {
            $message = str_contains(strtolower($exception->getMessage()), 'gd extension')
                ? 'PDF rendering needs imaging support on server. Please enable PHP GD extension or contact admin.'
                : 'Unable to render notice PDF right now. Please try again.';

            return redirect()->route('admin.documents.index')->withErrors(['pdf' => $message]);
        }
    }

    private function storeDocumentToken(Request $request, string $type, array $payload): string
    {
        $token = (string) Str::uuid();
        $key = $this->cacheKey($request->user()?->id, $type, $token);

        Cache::put($key, $payload, now()->addMinutes(20));

        return $token;
    }

    private function pullDocumentFromToken(Request $request, string $type, string $token): ?array
    {
        $key = $this->cacheKey($request->user()?->id, $type, $token);
        $payload = Cache::get($key);

        if (is_array($payload)) {
            return $payload;
        }

        return null;
    }

    private function cacheKey(?int $userId, string $type, string $token): string
    {
        return 'docgen:' . ($userId ?? 0) . ':' . $type . ':' . $token;
    }

    private function buildQuotationDocument(array $validated, string $preparedBy): array
    {
        $baseFreight = (float) ($validated['base_freight'] ?? 0);
        $fuelSurcharge = (float) ($validated['fuel_surcharge'] ?? 0);
        $handlingCharges = (float) ($validated['handling_charges'] ?? 0);
        $otherCharges = (float) ($validated['other_charges'] ?? 0);
        $discountAmount = (float) ($validated['discount_amount'] ?? 0);
        $gstPercent = (float) ($validated['gst_percent'] ?? 18);

        $subTotal = max(0, $baseFreight + $fuelSurcharge + $handlingCharges + $otherCharges - $discountAmount);
        $gstAmount = ($subTotal * $gstPercent) / 100;
        $grandTotal = $subTotal + $gstAmount;

        return [
            'quote_number' => $validated['quote_number'] ?: 'AGC-Q-' . now()->format('Ymd-His'),
            'prepared_at' => now()->format('d M Y h:i A'),
            'prepared_by' => $preparedBy,
            'client' => [
                'company_name' => $validated['company_name'],
                'attention_name' => $validated['attention_name'],
                'client_email' => $validated['client_email'] ?? null,
                'client_phone' => $validated['client_phone'] ?? null,
            ],
            'movement' => [
                'service_type' => $validated['service_type'],
                'origin' => $validated['origin'],
                'destination' => $validated['destination'],
                'cargo_type' => $validated['cargo_type'],
                'estimated_weight_kg' => (float) $validated['estimated_weight_kg'],
                'estimated_volume_cft' => isset($validated['estimated_volume_cft']) ? (float) $validated['estimated_volume_cft'] : null,
                'monthly_volume' => $validated['monthly_volume'] ?? null,
                'transit_commitment' => $validated['transit_commitment'] ?? 'As per agreed SLA',
            ],
            'pricing' => [
                'base_freight' => $baseFreight,
                'fuel_surcharge' => $fuelSurcharge,
                'handling_charges' => $handlingCharges,
                'other_charges' => $otherCharges,
                'discount_amount' => $discountAmount,
                'sub_total' => $subTotal,
                'gst_percent' => $gstPercent,
                'gst_amount' => $gstAmount,
                'grand_total' => $grandTotal,
            ],
            'commercial' => [
                'valid_until' => date('d M Y', strtotime((string) $validated['valid_until'])),
                'payment_terms' => $validated['payment_terms'] ?? 'Net 15 days from invoice date',
                'notes' => $validated['notes'] ?? null,
            ],
            'features' => $validated['features'] ?? [],
        ];
    }

    private function buildNoticeDocument(array $validated, string $preparedBy): array
    {
        $points = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['key_points'] ?? '')))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();

        return [
            'notice_number' => $validated['notice_number'] ?: 'AGC-N-' . now()->format('Ymd-His'),
            'title' => $validated['title'],
            'notice_to' => $validated['notice_to'],
            'department' => $validated['department'] ?? 'Operations',
            'effective_date' => date('d M Y', strtotime((string) $validated['effective_date'])),
            'reference' => $validated['reference'] ?? null,
            'priority' => $validated['priority'],
            'body' => $validated['body'],
            'key_points' => $points,
            'signatory_name' => $validated['signatory_name'],
            'signatory_designation' => $validated['signatory_designation'],
            'copy_to' => $validated['copy_to'] ?? null,
            'prepared_at' => now()->format('d M Y h:i A'),
            'prepared_by' => $preparedBy,
        ];
    }

    private function featureCatalog(): array
    {
        return [
            'Real-time Shipment Tracking Dashboard',
            'Proof-of-Delivery with Geo-tagged Photo',
            'Delivery Exception Escalation Workflow',
            'SLA Monitoring and Breach Alerts',
            'Dedicated Driver Assignment and Reassignment',
            'Hub and Warehouse Scan-based Operations',
            'Priority Cargo Handling and Escalation Desk',
            'Invoice, Payment and Audit-ready Documentation',
            'Monthly Performance Review with KPI Report',
            '24x7 Operations Support and Control Tower Visibility',
        ];
    }
}
