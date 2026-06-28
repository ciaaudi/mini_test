@extends('layouts.app')

@section('title', 'Edit User - Sales Inventory System')
@section('page_title', 'Edit User')
@section('page_description', 'Update user profile, role, and account status.')

@section('content')
    <div class="page-card">
        <form action="{{ route('users.update', $user) }}" method="POST" data-ajax-form>
            @csrf
            @method('PUT')
            @include('users.form')
        </form>
    </div>
@endsection
