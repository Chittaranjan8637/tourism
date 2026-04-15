@extends('customer.layouts.app')

@section('page-title', 'My Wishlist')
@section('page-subtitle', 'Saved trips you can revisit later. Remove items or keep them ready for your next getaway.')

@section('content')
    <div class="card card-list">
        @forelse($wishlists as $wishlist)
            <div class="list-row">
                <div>
                    <strong>{{ $wishlist->tourPackage?->title }}</strong>
                    <p>Location: {{ $wishlist->tourPackage?->location }}</p>
                    <p>Price: {{ $wishlist->tourPackage?->price }}</p>
                </div>
                <div>
                    <form action="{{ route('customer.wishlist.destroy', $wishlist) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-secondary">Remove</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <strong>No wishlist items found.</strong>
                <p>Save a package from the public listings to build your personal travel shortlist.</p>
            </div>
        @endforelse
    </div>
@endsection
