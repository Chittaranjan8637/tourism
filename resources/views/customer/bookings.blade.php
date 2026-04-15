@extends('customer.layouts.app')

@section('page-title', 'My Bookings')
@section('page-subtitle', 'Track your upcoming travels and review booking details in one elegant view.')

@section('content')
    <div class="card card-list">
        @forelse($bookings as $booking)
            <div class="list-row">
                <div>
                    <strong>{{ $booking->booking_no }}</strong>
                    <p>Travel Date: {{ $booking->travel_date }}</p>
                    <p>Status: {{ $booking->status }}</p>
                    <p>Total Amount: {{ $booking->total_amount }}</p>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <strong>No bookings found.</strong>
                <p>You haven’t booked any packages yet. Browse packages to start planning your next adventure.</p>
            </div>
        @endforelse
    </div>
@endsection
