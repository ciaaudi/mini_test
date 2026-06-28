@extends('layouts.app')

@section('title', 'Edit Product - Sales Inventory System')
@section('page_title', 'Edit Product')
@section('page_description', 'Update product master data.')

@section('content')
    <div class="page-card">
        <form action="{{ route('products.update', $product) }}" method="POST" data-ajax-form>
            @csrf
            @method('PUT')
            @include('products.form')
        </form>
    </div>
@endsection
