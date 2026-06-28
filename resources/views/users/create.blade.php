@extends('layouts.app')

@section('title', 'Create User - Sales Inventory System')
@section('page_title', 'Create User')
@section('page_description', 'Add a new application user.')

@section('content')
    <div class="page-card">
        <form action="{{ route('users.store') }}" method="POST" data-ajax-form>
            @csrf
            @include('users.form')
        </form>
    </div>
@endsection
