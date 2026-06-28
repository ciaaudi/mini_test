@extends('layouts.app')

@section('title', 'Create Product - Sales Inventory System')
@section('page_title', 'Create Product')
@section('page_description', 'Add a new product with manual product code.')

@section('content')
    <div class="page-card">
        <form action="{{ route('products.store') }}" method="POST" data-ajax-form>
            @csrf
            @include('products.form')
        </form>
    </div>
@endsection
