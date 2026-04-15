<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tourPackage->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="container">
        <nav class="nav-links" style="margin-bottom: 1rem;">
            <a href="{{ route('packages.index') }}" class="nav-link">← Back to Packages</a>
        </nav>

        @php
        $coverImage = null;
        $coverImagePath = $tourPackage->cover_image
        ? trim(str_replace('storage/', '', $tourPackage->cover_image), '/')
        : null;

        if ($coverImagePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($coverImagePath)) {
        $coverImage = \Illuminate\Support\Facades\Storage::disk('public')->url($coverImagePath);
        }
        @endphp

        <article class="card">
            <div class="package-card__media" style="min-height: 360px;">
                @if($coverImage)
                <img src="{{ $coverImage }}" alt="{{ $tourPackage->title }}">
                @else
                <div class="package-card__placeholder">Image unavailable</div>
                @endif
            </div>

            <div class="package-card__body" style="padding-top: 1.5rem;">
                <h1 class="package-card__title">{{ $tourPackage->title }}</h1>
                <div class="package-card__meta">
                    <p><strong>Location:</strong> {{ $tourPackage->location }}</p>
                    <p><strong>Price:</strong> {{ $tourPackage->price }}</p>
                    <p><strong>Duration:</strong> {{ $tourPackage->duration_days }} Days / {{ $tourPackage->duration_nights }} Nights</p>
                </div>
                <div class="package-card__meta" style="margin-top: 1rem;">
                    <p><strong>Description:</strong></p>
                    <p style="margin: 0; color: var(--text-secondary); line-height: 1.9;">{{ $tourPackage->description }}</p>
                </div>

                @auth
                <form action="{{ route('customer.wishlist.store', $tourPackage) }}" method="POST" style="margin-top: 1.75rem;">
                    @csrf
                    <button type="submit" class="btn btn-primary">Add to Wishlist</button>
                </form>
                @endauth
            </div>
        </article>
    </div>
</body>

</html>