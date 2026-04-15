<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_no',
        'user_id',
        'tour_package_id',
        'travel_date',
        'traveler_count',
        'total_amount',
        'status',
        'invoice_no',
        'notes',
    ];

    protected $casts = [
    'travel_date' => 'date',
    'total_amount' => 'decimal:2',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tourPackage()
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}