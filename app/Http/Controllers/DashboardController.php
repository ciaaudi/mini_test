<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $salesTotal = (float) Transaction::query()->sum('total');
        $purchaseTotal = (float) Purchase::query()->sum('total');
        $grossProfit = (float) TransactionDetail::query()->sum('gross_profit');
        $costTotal = (float) TransactionDetail::query()->sum('cost_amount');
        $stockValue = Product::query()->selectRaw('COALESCE(SUM(stock * cost_price), 0) as value')->value('value');
        $todaySales = (float) Transaction::query()->whereDate('invoice_date', today())->sum('total');
        $monthlySales = (float) Transaction::query()
            ->whereBetween('invoice_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('total');
        $monthlyProfit = (float) TransactionDetail::query()
            ->whereHas('transaction', fn ($query) => $query->whereBetween('invoice_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]))
            ->sum('gross_profit');

        return view('dashboard.index', [
            'totalProducts' => Product::query()->count(),
            'totalCustomers' => Customer::query()->count(),
            'totalTransactions' => Transaction::query()->count(),
            'totalPurchases' => Purchase::query()->count(),
            'totalSalesAmount' => $salesTotal,
            'totalPurchaseAmount' => $purchaseTotal,
            'grossProfit' => $grossProfit,
            'profitMargin' => $salesTotal > 0 ? round(($grossProfit / $salesTotal) * 100, 2) : 0,
            'costTotal' => $costTotal,
            'stockValue' => $stockValue,
            'todaySales' => $todaySales,
            'monthlySales' => $monthlySales,
            'monthlyProfit' => $monthlyProfit,
            'lowStockProducts' => Product::query()->where('stock', '<=', 10)->orderBy('stock')->get(),
            'recentTransactions' => Transaction::query()->latest()->limit(5)->get(),
            'recentPurchases' => Purchase::query()->latest()->limit(5)->get(),
            'topProducts' => TransactionDetail::query()
                ->select('product_code', 'product_name')
                ->selectRaw('SUM(qty) as total_qty, SUM(amount) as total_sales, SUM(gross_profit) as total_profit')
                ->groupBy('product_code', 'product_name')
                ->orderByDesc('total_sales')
                ->limit(5)
                ->get(),
            'monthlySalesTrend' => Transaction::query()
                ->selectRaw('DATE(invoice_date) as sales_date, SUM(total) as total')
                ->whereBetween('invoice_date', [now()->subDays(13)->toDateString(), now()->toDateString()])
                ->groupBy(DB::raw('DATE(invoice_date)'))
                ->orderBy('sales_date')
                ->get(),
        ]);
    }
}
