<?php

namespace App\Http\Controllers;

use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function profit(Request $request): View
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        $details = TransactionDetail::query()
            ->with('transaction')
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('invoice_date', [$dateFrom, $dateTo]);
            })
            ->latest()
            ->get();

        return view('reports.profit', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'details' => $details,
            'salesTotal' => $details->sum('amount'),
            'costTotal' => $details->sum('cost_amount'),
            'grossProfitTotal' => $details->sum('gross_profit'),
        ]);
    }
}
