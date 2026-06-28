@extends('layouts.app')

@section('title', 'Purchase '.$purchase->purchase_number.' - Sales Inventory System')
@section('page_title', 'Purchase Detail')
@section('page_description', 'Review purchase stock-in details.')

@section('content')
    <div class="page-card">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-4">
            <div>
                <h2 class="h4 mb-1">{{ $purchase->purchase_number }}</h2>
                <div class="text-muted">Purchase Date: {{ $purchase->purchase_date->format('d M Y') }}</div>
            </div>
            <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="text-muted mb-1">Supplier</div>
                    <div class="fw-bold">{{ $purchase->supplier_name }}</div>
                    <div>{{ $purchase->notes ?: 'No notes.' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="text-muted mb-1">Summary</div>
                    <div class="d-flex justify-content-between">
                        <span>Total Items</span>
                        <strong>{{ number_format($purchase->details->sum('qty')) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total Amount</span>
                        <strong>Rp {{ number_format($purchase->total, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Cost Price</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchase->details as $detail)
                        <tr>
                            <td>{{ $detail->product_code }}</td>
                            <td>{{ $detail->product_name }}</td>
                            <td class="text-end">{{ number_format($detail->qty) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->cost_price, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th class="text-end">Rp {{ number_format($purchase->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
