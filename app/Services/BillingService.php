<?php

namespace App\Services;

class BillingService
{
    public function calculateGstInvoice(float $taxableAmount, float $gstPercent = 18): array
    {
        $gstAmount = round(($taxableAmount * $gstPercent) / 100, 2);

        return [
            'taxable_amount' => $taxableAmount,
            'gst_percent' => $gstPercent,
            'gst_amount' => $gstAmount,
            'total_amount' => round($taxableAmount + $gstAmount, 2),
        ];
    }
}
