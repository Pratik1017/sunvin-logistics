<?php

namespace App\Services;

class CargoBarcodeService
{
    public function buildPayload(string $trackingId): string
    {
        $normalized = strtoupper(trim($trackingId));
        $checksum = $this->checksum($normalized);

        return $normalized . '|' . $checksum;
    }

    public function validatePayload(string $payload, ?string $expectedTrackingId = null): array
    {
        $payload = strtoupper(trim($payload));
        $parts = explode('|', $payload);

        if (count($parts) !== 2 || $parts[0] === '' || strlen($parts[1]) !== 2) {
            return ['valid' => false, 'error' => 'Invalid barcode payload format.'];
        }

        [$trackingId, $checksum] = $parts;
        if (!preg_match('/^AGC-[A-Z]{3}-\d{6}$/', $trackingId)) {
            return ['valid' => false, 'error' => 'Barcode tracking ID format is invalid.'];
        }

        if ($this->checksum($trackingId) !== $checksum) {
            return ['valid' => false, 'error' => 'Barcode checksum does not match.'];
        }

        if ($expectedTrackingId !== null && strtoupper(trim($expectedTrackingId)) !== $trackingId) {
            return ['valid' => false, 'error' => 'Barcode does not belong to this shipment.'];
        }

        return [
            'valid' => true,
            'tracking_id' => $trackingId,
            'checksum' => $checksum,
        ];
    }

    public function renderSvg(string $payload, int $height = 64): string
    {
        $payload = strtoupper(trim($payload));
        $encoded = '10101100';

        foreach (str_split($payload) as $char) {
            $encoded .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
            $encoded .= '0';
        }

        $encoded .= '11001010';

        $barWidth = 2;
        $quietZone = 12;
        $x = $quietZone;
        $rects = [];

        foreach (str_split($encoded) as $bit) {
            if ($bit === '1') {
                $rects[] = '<rect x="' . $x . '" y="0" width="' . $barWidth . '" height="' . $height . '" fill="#111827" />';
            }

            $x += $barWidth;
        }

        $totalWidth = $x + $quietZone;
        $labelY = $height + 18;
        $escaped = htmlspecialchars($payload, ENT_QUOTES, 'UTF-8');

        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $totalWidth . '" height="' . ($height + 24) . '" viewBox="0 0 ' . $totalWidth . ' ' . ($height + 24) . '">' .
            '<rect x="0" y="0" width="' . $totalWidth . '" height="' . ($height + 24) . '" fill="#ffffff" />' .
            implode('', $rects) .
            '<text x="' . ($totalWidth / 2) . '" y="' . $labelY . '" text-anchor="middle" font-family="DejaVu Sans, sans-serif" font-size="11" fill="#374151">' . $escaped . '</text>' .
            '</svg>';
    }

    private function checksum(string $trackingId): string
    {
        $sum = 0;

        foreach (str_split($trackingId) as $char) {
            $sum += ord($char);
        }

        return str_pad((string) ($sum % 97), 2, '0', STR_PAD_LEFT);
    }
}
