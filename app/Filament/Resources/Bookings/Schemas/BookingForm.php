<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Booking Information')
                    ->schema([
                        TextInput::make('booking_no')
                            ->required()
                            ->maxLength(255),

                        Select::make('user_id')
                            ->label('User')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('tour_package_id')
                            ->label('Tour Package')
                            ->relationship('tourPackage', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('travel_date')
                            ->required(),

                        TextInput::make('traveler_count')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(1),

                        TextInput::make('total_amount')
                            ->required()
                            ->numeric()
                            ->prefix('₹'),

                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->required(),

                        TextInput::make('invoice_no')
                            ->maxLength(255),

                        Textarea::make('notes')
                            ->rows(4),
                    ])
                    ->columns(2),
            ]);
    }
}