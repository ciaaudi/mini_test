@extends('layouts.app')

@section('title', 'Customers - Sales Inventory System')
@section('page_title', 'Customers')
@section('page_description', 'Manage customer master data and addresses.')

@section('content')
    <div class="page-card">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Customer List</h2>
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create Customer
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle" data-datatable>
                <thead>
                    <tr>
                        <th>Customer Code</th>
                        <th>Customer Name</th>
                        <th>Full Address</th>
                        <th>Province</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td>{{ $customer->customer_code }}</td>
                            <td>{{ $customer->customer_name }}</td>
                            <td>{{ $customer->full_address }}</td>
                            <td>{{ $customer->province }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary" title="Edit Customer">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if ($customer->transactions_count > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Customer cannot be deleted because it already has transactions." disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" data-confirm-delete>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Customer">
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
