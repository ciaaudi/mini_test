@extends('layouts.app')

@section('title', 'Edit Customer - Sales Inventory System')
@section('page_title', 'Edit Customer')
@section('page_description', 'Update customer master data.')

@section('content')
    <div class="page-card">
        <form action="{{ route('customers.update', $customer) }}" method="POST" data-ajax-form>
            @csrf
            @method('PUT')
            @include('customers.form')
        </form>
    </div>
@endsection
