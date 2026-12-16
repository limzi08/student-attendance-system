<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Filament\Tables;
use Carbon\Carbon;

class LatestAttendanceWidget extends TableWidget
{
    protected static ?string $heading = 'Kehadiran Hari Inii';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
{
    $user = auth()->user();
    
    // 🌟 PERBAIKAN: Tambahkan 'dosen' ke dalam array hasAnyRole
    $canViewAll = $user ? $user->hasAnyRole(['super_admin', 'Dosen']) : false;

    $query = Attendance::query()
        // Pro-tip: Tambahkan 'company' di eager loading agar tidak terkena N+1 query karena memanggil company.name
        ->with(['user', 'company']) 
        ->whereDate('attendance_date', Carbon::today())
        ->latest('check_in_time');

    // Jika BUKAN super_admin/dosen, baru kunci query berdasarkan user_id masing-masing (untuk Mahasiswa)
    if (! $canViewAll && $user) {
        $query->where('user_id', $user->id);
    } 

    return $table
        ->query($query)
        ->columns([
            Tables\Columns\TextColumn::make('user.name')
                ->label('Nama')
                ->searchable()
                ->sortable(),
                
            Tables\Columns\TextColumn::make('user.employee_id')
                ->label('NIM')
                ->searchable(),
                
            Tables\Columns\TextColumn::make('check_in_time')
                ->label('Waktu Masuk')
                ->dateTime('H:i')
                ->sortable(),
                
            Tables\Columns\TextColumn::make('check_out_time')
                ->label('Waktu Keluar')
                ->dateTime('H:i')
                ->placeholder('-')
                ->sortable(),
            Tables\Columns\BadgeColumn::make('company.name')
                ->label('Mata Kuliah')
                ->searchable()
                ->sortable(),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'success' => 'on_time',
                    'warning' => 'late',
                ])
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'on_time' => 'Tepat Waktu',
                    'late' => 'Terlambat',
                    default => $state,
                }),
        ])
        ->defaultSort('check_in_time', 'desc');
}
    
}
