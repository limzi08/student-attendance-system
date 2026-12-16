<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use PhpParser\Node\Stmt\Label;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                DatePicker::make('attendance_date')
                    ->label('Tanggal Kehadiran')
                    ->required(),
                DateTimePicker::make('check_in_time')
                    ->label('Waktu Absen Masuk')
                    ->required(),
                TextInput::make('check_in_latitude')
                    ->label('Lintang Absen Masuk')
                    ->required()
                    ->numeric(),
                TextInput::make('check_in_longitude')
                    ->label('Bujur Absen Masuk')
                    ->required()
                    ->numeric(),
                TextInput::make('check_in_photo')
                    ->label('Foto Absen Masuk')
                    ->required(),
                DateTimePicker::make('check_out_time')
                    ->label('Waktu Absen Keluar'),
                TextInput::make('check_out_latitude')
                    ->label('Lintang Absen Keluar')
                    ->numeric(),
                TextInput::make('check_out_longitude')
                    ->label('Bujur Absen Keluar')
                    ->numeric(),
                TextInput::make('check_out_photo')
                    ->label('Foto Absen Keluar'),
                Select::make('status')
                    ->options(['on_time' => 'Tepat Waktu', 'late' => 'Terlambat'])
                    ->default('on_time')
                    ->required(),
            ]);
    }
}
