@extends('layouts.app')

@section('title', 'Profit Report - Sales Inventory System')
@section('page_title', 'Profit Report')
@section('page_description', 'Analyze sales, cost, and gross profit by invoice detail.')

@section('content')
    <div class="page-card mb-3">
        <form action="{{ route('reports.profit') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-4">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Apply Filter
                </button>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="text-muted">Sales Amount</div>
                <div class="h4 mb-0">Rp {{ number_format($salesTotal, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="text-muted">Cost Amount</div>
                <div class="h4 mb-0">Rp {{ number_format($costTotal, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="text-muted">Gross Profit</div>
                <div class="h4 mb-0">Rp {{ number_format($grossProfitTotal, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="page-card">
        <div class="table-responsive">
            <table class="table table-striped align-middle" data-datatable>
                <thead>
                    <tr>
                        <th>Invoice Date</th>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Sales</th>
                        <th class="text-end">Cost</th>
                        <th class="text-end">Gross Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($details as $detail)
                        <tr>
                            <td>{{ $detail->transaction->invoice_date->format('d M Y') }}</td>
                            <td>{{ $detail->invoice_number }}</td>
                            <td>{{ $detail->transaction->customer_name }}</td>
                            <td>
                                <div class="fw-semibold">{{ $detail->product_name }}</div>
                                <small class="text-muted">{{ $detail->product_code }}</small>
                            </td>
                            <td class="text-end">{{ number_format($detail->qty) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->amount, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->cost_amount, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->gross_profit, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
