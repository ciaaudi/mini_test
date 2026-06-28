<?php

namespace App\Services;

use App\Models\Purchase;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class PurchaseNumberService
{
    public function generate(CarbonInterface|string $purchaseDate): string
    {
        $date = is_string($purchaseDate) ? Carbon::parse($purchaseDate) : $purchaseDate;
        $prefix = 'PO/'.$date->format('ym');

        $latestNumber = Purchase::query()
            ->where('purchase_number', 'like', $prefix.'/%')
            ->lockForUpdate()
            ->orderByDesc('purchase_number')
            ->value('purchase_number');

        $nextNumber = $latestNumber
            ? ((int) str($latestNumber)->afterLast('/')->toString()) + 1
            : 1;

        return sprintf('%s/%04d', $prefix, $nextNumber);
    }
}
