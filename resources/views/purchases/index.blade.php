@extends('layouts.app')

@section('title', 'Purchases - Sales Inventory System')
@section('page_title', 'Purchases')
@section('page_description', 'Record stock-in purchases and maintain product cost.')

@section('content')
    <div class="page-card">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Purchase List</h2>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create Purchase
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle" data-datatable>
                <thead>
                    <tr>
                        <th>Purchase Number</th>
                        <th>Purchase Date</th>
                        <th>Supplier</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->purchase_number }}</td>
                            <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                            <td>{{ $purchase->supplier_name }}</td>
                            <td class="text-end">Rp {{ number_format($purchase->total, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-outline-primary" title="View Purchase">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" data-confirm-delete>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Purchase">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
