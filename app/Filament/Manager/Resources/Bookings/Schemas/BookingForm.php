<?php

namespace App\Filament\Manager\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('booking_no')
                    ->required()
                    ->maxLength(255),

                Select::make('user_id')
                    ->relationship(name: 'user', titleAttribute: 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('tour_package_id')
                    ->relationship(name: 'tourPackage', titleAttribute: 'title')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('travel_date')
                    ->required(),

                TextInput::make('traveler_count')
                    ->required()
                    ->numeric()
                    ->default(1),

                TextInput::make('total_amount')
                    ->required()
                    ->numeric(),

                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),

                TextInput::make('invoice_no')
                    ->default(null)
                    ->maxLength(255),

                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}