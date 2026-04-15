<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Customer Portal')</title>
    @php
    $customerCss = null;
    $manifestPath = public_path('build/manifest.json');
    if (file_exists($manifestPath)) {
    $manifest = json_decode(file_get_contents($manifestPath), true);
    if (isset($manifest['resources/css/app.css']['file'])) {
    $customerCss = asset('build/' . $manifest['resources/css/app.css']['file']);
    }
    }
    @endphp

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($customerCss)
    <link rel="stylesheet" href="{{ $customerCss }}">
    @endif
</head>

<body class="customer-shell">
    <div class="customer-main">
        <div class="customer-layout">
            <aside class="customer-sidebar">
                <h2>Customer Portal</h2>
                <a href="{{ route('customer.dashboard') }}" class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('customer.profile') }}" class="{{ request()->routeIs('customer.profile') ? 'active' : '' }}">Profile</a>
                <a href="{{ route('customer.bookings') }}" class="{{ request()->routeIs('customer.bookings') ? 'active' : '' }}">My Bookings</a>
                <a href="{{ route('customer.wishlist') }}" class="{{ request()->routeIs('customer.wishlist') ? 'active' : '' }}">Wishlist</a>
                <a href="{{ route('customer.reviews') }}" class="{{ request()->routeIs('customer.reviews') ? 'active' : '' }}">Reviews</a>

                <div class="customer-aside-footer">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="customer-button">Logout</button>
                    </form>
                </div>
            </aside>

            <main>
                <header class="customer-header">
                    <div>
                        <h1>@yield('page-title', 'Welcome')</h1>
                        <p>@yield('page-subtitle', 'Manage your bookings, wishlist, and profile with an elevated travel dashboard.')</p>
                    </div>
                </header>

                @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>