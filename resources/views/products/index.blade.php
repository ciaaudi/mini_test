@extends('layouts.app')

@section('title', 'Products - Sales Inventory System')
@section('page_title', 'Products')
@section('page_description', 'Manage product master data and current stock.')

@section('content')
    <div class="page-card">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Product List</h2>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create Product
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle" data-datatable>
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th class="text-end">Cost Price</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        @php
                            $hasTransactions = ($product->transaction_details_count + $product->purchase_details_count) > 0;
                        @endphp
                        <tr>
                            <td>{{ $product->product_code }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td class="text-end">Rp {{ number_format($product->cost_price, 2) }}</td>
                            <td class="text-end">Rp {{ number_format($product->price, 2) }}</td>
                            <td class="text-end">{{ number_format($product->stock) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Edit Product">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if ($hasTransactions)
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Product cannot be deleted because it already has transactions." disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" data-confirm-delete>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Product">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
