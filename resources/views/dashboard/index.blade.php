@extends('layouts.app')

@section('title', 'Dashboard - Sales Inventory System')
@section('page_title', 'Executive Dashboard')
@section('page_description', 'Monitor sales, purchases, margin, stock value, and operational risks.')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted">Total Sales</div>
                        <div class="h4 mb-0">Rp {{ number_format($totalSalesAmount, 2) }}</div>
                        <small class="text-muted">Today: Rp {{ number_format($todaySales, 2) }}</small>
                    </div>
                    <div class="metric-icon"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted">Gross Profit</div>
                        <div class="h4 mb-0">Rp {{ number_format($grossProfit, 2) }}</div>
                        <small class="text-muted">Margin: {{ number_format($profitMargin, 2) }}%</small>
                    </div>
                    <div class="metric-icon"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted">Purchase Spend</div>
                        <div class="h4 mb-0">Rp {{ number_format($totalPurchaseAmount, 2) }}</div>
                        <small class="text-muted">{{ number_format($totalPurchases) }} purchase records</small>
                    </div>
                    <div class="metric-icon"><i class="bi bi-bag-plus"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted">Stock Value</div>
                        <div class="h4 mb-0">Rp {{ number_format($stockValue, 2) }}</div>
                        <small class="text-muted">{{ number_format($totalProducts) }} active products</small>
                    </div>
                    <div class="metric-icon"><i class="bi bi-boxes"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="metric-card">
                <div class="text-muted">Customers</div>
                <div class="h3 mb-0">{{ number_format($totalCustomers) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card">
                <div class="text-muted">Transactions</div>
                <div class="h3 mb-0">{{ number_format($totalTransactions) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card">
                <div class="text-muted">Monthly Sales</div>
                <div class="h5 mb-0">Rp {{ number_format($monthlySales, 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card">
                <div class="text-muted">Monthly Profit</div>
                <div class="h5 mb-0">Rp {{ number_format($monthlyProfit, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-6">
            <div class="page-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h5 mb-0">Top Selling Products</h2>
                        <small class="text-muted">Ranked by sales amount.</small>
                    </div>
                    <a href="{{ route('reports.profit') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> Profit Report
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Sales</th>
                                <th class="text-end">Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topProducts as $product)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $product->product_name }}</div>
                                        <small class="text-muted">{{ $product->product_code }}</small>
                                    </td>
                                    <td class="text-end">{{ number_format($product->total_qty) }}</td>
                                    <td class="text-end">Rp {{ number_format($product->total_sales, 2) }}</td>
                                    <td class="text-end">Rp {{ number_format($product->total_profit, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No sales data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="page-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h5 mb-0">Low Stock Products</h2>
                        <small class="text-muted">Products with stock of 10 or below.</small>
                    </div>
                    <a href="{{ route('purchases.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-bag-plus"></i> Add Purchase
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Cost</th>
                                <th class="text-end">Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $product)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $product->product_name }}</div>
                                        <small class="text-muted">{{ $product->product_code }}</small>
                                    </td>
                                    <td class="text-end">Rp {{ number_format($product->cost_price, 2) }}</td>
                                    <td class="text-end">
                                        <span class="badge text-bg-warning">{{ $product->stock }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No low stock products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="page-card h-100">
                <h2 class="h5 mb-3">Recent Transactions</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->invoice_number }}</td>
                                    <td>{{ $transaction->customer_name }}</td>
                                    <td class="text-end">Rp {{ number_format($transaction->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No recent transactions.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="page-card h-100">
                <h2 class="h5 mb-3">Recent Purchases</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Purchase</th>
                                <th>Supplier</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentPurchases as $purchase)
                                <tr>
                                    <td>{{ $purchase->purchase_number }}</td>
                                    <td>{{ $purchase->supplier_name }}</td>
                                    <td class="text-end">Rp {{ number_format($purchase->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No recent purchases.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
