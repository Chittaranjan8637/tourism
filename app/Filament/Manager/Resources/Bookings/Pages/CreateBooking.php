<?php

namespace App\Filament\Manager\Resources\Bookings\Pages;

use App\Filament\Manager\Resources\Bookings\BookingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;
}
