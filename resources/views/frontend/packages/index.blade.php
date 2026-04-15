<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="container">
        <header class="section-header">
            <div>
                <h1 class="section-heading">Explore premium tour experiences</h1>
                <p class="section-subtitle">Curated travel adventures, elevated presentation, and fast package discovery for your next journey.</p>
            </div>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Home</a>
                @auth
                <a href="{{ route('customer.dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('customer.wishlist') }}" class="nav-link">Wishlist</a>
                @else
                <a href="/admin/login" class="nav-link">Admin</a>
                <a href="/manager/login" class="nav-link">Manager</a>
                @endauth
            </nav>
        </header>

        @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
        @endif

        <section class="hero-banner">
            <div class="hero-banner-content">
                <h2 class="hero-banner-title">Luxury travel made effortless</h2>
                <p class="hero-banner-text">Find beautiful packages with premium image cards, clear pricing, and an easy route to saving your favorites.</p>
                <div class="hero-banner-actions">
                    <a href="#packages" class="btn btn-primary">Browse Packages</a>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Open Dashboard</a>
                </div>
            </div>
        </section>

        <div id="packages" class="package-grid">
            @forelse($packages as $package)
            @php
            $coverImage = null;
            $coverImagePath = $package->cover_image
            ? trim(str_replace('storage/', '', $package->cover_image), '/')
            : null;

            if ($coverImagePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($coverImagePath)) {
            $coverImage = \Illuminate\Support\Facades\Storage::disk('public')->url($coverImagePath);
            }
            @endphp

            <article class="package-card">
                <div class="package-card__media">
                    @if($coverImage)
                    <img src="{{ $coverImage }}" alt="{{ $package->title }}">
                    @else
                    <div class="package-card__placeholder">Image unavailable</div>
                    @endif
                </div>

                <div class="package-card__body">
                    <h3 class="package-card__title">{{ $package->title }}</h3>
                    <div class="package-card__meta">
                        <p><strong>Location:</strong> {{ $package->location }}</p>
                        <p><strong>Price:</strong> {{ $package->price }}</p>
                        <p><strong>Duration:</strong> {{ $package->duration_days }} Days / {{ $package->duration_nights }} Nights</p>
                    </div>
                    <div class="package-card__actions">
                        <a href="{{ route('packages.show', $package) }}" class="btn btn-primary">View Details</a>

                        @auth
                        <form action="{{ route('customer.wishlist.store', $package) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-secondary">Add to Wishlist</button>
                        </form>
                        @endauth
                    </div>
                </div>
            </article>
            @empty
            <div class="empty-state">
                <strong>No tour packages found.</strong>
                <p>Please check back later or contact support if you believe this is an error.</p>
            </div>
            @endforelse
        </div>
    </div>
</body>

</html>