@extends('customer.layouts.app')

@section('page-title', 'Customer Dashboard')
@section('page-subtitle')
Welcome back, {{ auth()->user()->name }}. Manage your bookings, wishlist, and profile from one premium dashboard.
@endsection

@section('content')
    <div class="card">
        <h2>Welcome, {{ auth()->user()->name }}.</h2>
        <p>Find your saved trips, review your bookings, and update your profile in one place.</p>
    </div>
@endsection
