@extends('layouts.app')

@section('title', 'Invoice '.$transaction->invoice_number.' - Sales Inventory System')
@section('page_title', 'Invoice Detail')
@section('page_description', 'Review and print transaction invoice.')

@push('styles')
    <style>
        .print-only {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            body {
                background: #fff;
                font-size: 10px;
            }

            .page-card {
                padding: 0;
            }

            .screen-only {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .invoice-print-table {
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                font-size: 9px;
            }

            .invoice-print-table th,
            .invoice-print-table td {
                border: 1px solid #d9e2ef;
                padding: 4px 5px;
                vertical-align: top;
                word-break: break-word;
            }

            .invoice-print-table th {
                background: #f4f7fb !important;
            }

            .invoice-print-table .col-code {
                width: 13%;
            }

            .invoice-print-table .col-product {
                width: 24%;
            }

            .invoice-print-table .col-qty {
                width: 7%;
            }

            .invoice-print-table .col-money {
                width: 14%;
            }

            .invoice-print-table .col-discount {
                width: 14%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-card">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-4">
            <div>
                <h2 class="h4 mb-1">{{ $transaction->invoice_number }}</h2>
                <div class="text-muted">Invoice Date: {{ $transaction->invoice_date->format('d M Y') }}</div>
            </div>
            <div class="d-flex gap-2 no-print">
                <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print Invoice
                </button>
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Back</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="text-muted mb-1">Customer</div>
                    <div class="fw-bold">{{ $transaction->customer_code }} - {{ $transaction->customer_name }}</div>
                    <div>{{ $transaction->customer_address }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="text-muted mb-1">Summary</div>
                    <div class="d-flex justify-content-between">
                        <span>Total Items</span>
                        <strong>{{ number_format($transaction->details->sum('qty')) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total Amount</span>
                        <strong>Rp {{ number_format($transaction->total, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive screen-only">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Cost</th>
                        <th class="text-end">Disc 1</th>
                        <th class="text-end">Disc 2</th>
                        <th class="text-end">Disc 3</th>
                        <th class="text-end">Net Price</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Gross Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->details as $detail)
                        <tr>
                            <td>{{ $detail->product_code }}</td>
                            <td>{{ $detail->product_name }}</td>
                            <td class="text-end">{{ number_format($detail->qty) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->price, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->cost_price, 2) }}</td>
                            <td class="text-end">{{ number_format($detail->disc_1, 2) }}%</td>
                            <td class="text-end">{{ number_format($detail->disc_2, 2) }}%</td>
                            <td class="text-end">{{ number_format($detail->disc_3, 2) }}%</td>
                            <td class="text-end">Rp {{ number_format($detail->net_price, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->amount, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->gross_profit, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="9" class="text-end">Grand Total</th>
                        <th class="text-end">Rp {{ number_format($transaction->total, 2) }}</th>
                        <th class="text-end">Rp {{ number_format($transaction->details->sum('gross_profit'), 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="print-only">
            <table class="invoice-print-table">
                <thead>
                    <tr>
                        <th class="col-code">Product Code</th>
                        <th class="col-product">Product Name</th>
                        <th class="col-qty text-end">Qty</th>
                        <th class="col-money text-end">Price</th>
                        <th class="col-discount text-end">Discount</th>
                        <th class="col-money text-end">Net Price</th>
                        <th class="col-money text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->details as $detail)
                        @php
                            $discounts = collect([
                                'Disc 1' => $detail->disc_1,
                                'Disc 2' => $detail->disc_2,
                                'Disc 3' => $detail->disc_3,
                            ])->filter(fn ($discount) => (float) $discount > 0);
                        @endphp
                        <tr>
                            <td>{{ $detail->product_code }}</td>
                            <td>{{ $detail->product_name }}</td>
                            <td class="text-end">{{ number_format($detail->qty) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->price, 2) }}</td>
                            <td class="text-end">
                                @foreach ($discounts as $label => $discount)
                                    <div>{{ $label }}: {{ number_format($discount, 2) }}%</div>
                                @endforeach
                            </td>
                            <td class="text-end">Rp {{ number_format($detail->net_price, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($detail->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="6" class="text-end">Grand Total</th>
                        <th class="text-end">Rp {{ number_format($transaction->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
