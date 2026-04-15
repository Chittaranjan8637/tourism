<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'duration_days',
        'duration_nights',
        'location',
        'cover_image',
        'max_travelers',
        'status',
        'featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function images()
    {
        return $this->hasMany(PackageImage::class);
    }

    public function wishlistedByUsers()
    {
        return $this->belongsToMany(User::class, 'wishlists', 'tour_package_id', 'user_id')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
