@extends('layouts.app')

@section('title', 'Create Customer - Sales Inventory System')
@section('page_title', 'Create Customer')
@section('page_description', 'Add customer identity and full address information.')

@section('content')
    <div class="page-card">
        <form action="{{ route('customers.store') }}" method="POST" data-ajax-form>
            @csrf
            @include('customers.form')
        </form>
    </div>
@endsection
