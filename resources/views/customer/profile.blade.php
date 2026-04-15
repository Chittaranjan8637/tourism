@extends('customer.layouts.app')

@section('page-title', 'My Profile')
@section('page-subtitle', 'Keep your contact details up to date for a seamless customer experience.')

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('customer.profile.update') }}" class="form-grid">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}">
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
@endsection
