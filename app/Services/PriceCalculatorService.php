<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceOption;
use InvalidArgumentException;

class PriceCalculatorService
{
    /**
     * Calculate item price and option breakdown securely on server.
     *
     * @param Service $service
     * @param int $pageCount
     * @param int $quantity
     * @param array $selectedOptionIds Array of service_option IDs
     * @return array
     */
    public function calculate(Service $service, int $pageCount, int $quantity, array $selectedOptionIds = []): array
    {
        if ($pageCount < 1) {
            throw new InvalidArgumentException('Jumlah halaman minimal 1.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah salinan/eksemplar minimal 1.');
        }

        if (!$service->is_active) {
            throw new InvalidArgumentException('Layanan yang dipilih sedang tidak aktif.');
        }

        // Fetch options linked to this service
        $options = ServiceOption::where('service_id', $service->id)
            ->whereIn('id', $selectedOptionIds)
            ->where('is_active', true)
            ->get();

        $basePrice = (float) $service->base_price;
        $optionsAdditionalTotal = 0.0;
        $optionsBreakdown = [];

        foreach ($options as $option) {
            $addPrice = (float) $option->additional_price;
            $optionsAdditionalTotal += $addPrice;
            $optionsBreakdown[] = [
                'id' => $option->id,
                'option_type' => $option->option_type,
                'option_name' => $option->option_name,
                'additional_price' => $addPrice,
            ];
        }

        $unitPrice = $basePrice + $optionsAdditionalTotal;

        // For sheet-based services (print, fotokopi), pricing is typically per billed page * copies
        // For per-document or per-book services (scan, jilid), pricing is per unit * copies
        if (in_array($service->category, ['print', 'fotokopi'], true)) {
            $subtotal = $unitPrice * $pageCount * $quantity;
        } elseif ($service->category === 'scan') {
            $subtotal = $unitPrice * $pageCount * $quantity;
        } else {
            // jilid, laminasi
            $subtotal = $unitPrice * $pageCount * $quantity;
        }

        return [
            'service_id' => $service->id,
            'service_name' => $service->name,
            'base_price' => round($basePrice, 2),
            'unit_price' => round($unitPrice, 2),
            'page_count' => $pageCount,
            'quantity' => $quantity,
            'options' => $optionsBreakdown,
            'subtotal' => round($subtotal, 2),
        ];
    }
}

