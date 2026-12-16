<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Mata kuliah & Semester')
                    ->required(),
                TextInput::make('address')
                    ->label('Ruangan'),
                TextInput::make('latitude')
                    ->label('Lintang')
                    ->required()
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Bujur')
                    ->required()
                    ->numeric(),
                TextInput::make('radius')
                    ->required()
                    ->numeric()
                    ->default(100),
                TimePicker::make('work_start_time')
                    ->label('Jam Mulai Kuliah')
                    ->required(),
                TimePicker::make('work_end_time')
                    ->label('Jam Selesai Kuliah')
                    ->required(),
                Toggle::make('require_geolocation')
                    ->label('Mata Kuliah Offline')
                    ->default(true)
                    ->inline(false),
                // Toggle::make('require_liveness')
                //     ->label('Aktifkan Validasi Liveness')
                //     ->default(true)
                //     ->inline(false),
                // Toggle::make('require_face_recognition')
                //     ->label('Aktifkan Validasi Pengenalan Wajah')
                //     ->default(true)
                //     ->inline(false),
            ]);
    }
}
