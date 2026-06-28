<?php

namespace App\Services;

use App\Models\Transaction;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class InvoiceNumberService
{
    public function generate(CarbonInterface|string $invoiceDate): string
    {
        $date = is_string($invoiceDate) ? Carbon::parse($invoiceDate) : $invoiceDate;
        $prefix = 'INV/'.$date->format('ym');

        $latestInvoice = Transaction::query()
            ->where('invoice_number', 'like', $prefix.'/%')
            ->lockForUpdate()
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $nextNumber = 1;

        if ($latestInvoice) {
            $nextNumber = ((int) str($latestInvoice)->afterLast('/')->toString()) + 1;
        }

        return sprintf('%s/%04d', $prefix, $nextNumber);
    }
}
