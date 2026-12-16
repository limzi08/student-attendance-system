<?php

namespace App\Filament\Resources\Attendances;

use App\Exports\AttendancesExport;
use App\Filament\Resources\Attendances\Pages\CreateAttendance;
use App\Filament\Resources\Attendances\Pages\EditAttendance;
use App\Filament\Resources\Attendances\Pages\ListAttendances;
use App\Filament\Resources\Attendances\Schemas\AttendanceForm;
use App\Models\Attendance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $recordTitleAttribute = 'no';
    protected static ?string $pluralLabel = 'Kehadiran';

    public static function form(Schema $schema): Schema
    {
        return AttendanceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Pengguna')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('attendance_date')
                    ->label('Tanggal Kehadiran')
                    ->date()
                    ->sortable(),
                TextColumn::make('check_in_time')
                    ->label('Waktu Masuk')
                    ->dateTime()
                    ->sortable(),
                ImageColumn::make('check_in_photo')
                    ->label('Foto Masuk')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('check_out_time')
                    ->label('Waktu Keluar')
                    ->dateTime()
                    ->placeholder('-'),
                ImageColumn::make('check_out_photo')
                    ->label('Foto Keluar')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'on_time' => 'success',
                        'late'    => 'danger',
                        default   => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'on_time' => 'Tepat Waktu',
                        'late'    => 'Terlambat',
                        default   => $state,
                    }),
                TextColumn::make('company.name')
                    ->label('Mata Kuliah')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('company.require_geolocation')
                    ->label('Metode Presensi')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Offline' : 'Online')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'warning' : 'success')
                    ->icon(fn (bool $state): string => $state ? 'heroicon-o-phone-x-mark' : 'heroicon-o-wifi'),
            ])
            // Grouping berdasarkan Mata Kuliah
            ->groups([
                Group::make('company.name')
                    ->label('Mata Kuliah')
                    ->collapsible(),
            ])
            // Filter berdasarkan Mata Kuliah
            ->filters([
                SelectFilter::make('company_id')
                    ->label('Mata Kuliah')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->headerActions([
                Action::make('exportExcel')
                    ->label('Export Excel')
                    ->action(function ($livewire) {
                        // Ambil query dasar
                        $query = Attendance::query();

                        // Terapkan filter mata kuliah jika ada
                        $filters = $livewire->tableFilters ?? [];
                        if (isset($filters['company_id']['value']) && !empty($filters['company_id']['value'])) {
                            $query->where('company_id', $filters['company_id']['value']);
                        }

                        // Terapkan pencarian jika ada
                        if ($search = $livewire->tableSearch ?? null) {
                            $query->where(function ($q) use ($search) {
                                $q->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                                  ->orWhereHas('company', fn($q) => $q->where('name', 'like', "%{$search}%"));
                            });
                        }

                        // Terapkan scope user
                        $query = static::applyUserScope($query);

                        // Eager loading
                        $query->with(['user', 'company']);

                        return Excel::download(
                            new AttendancesExport($query),
                            'kehadiran-' . now()->format('Y-m-d') . '.xlsx'
                        );
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListAttendances::route('/'),
            'create' => CreateAttendance::route('/create'),
            'edit'   => EditAttendance::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        if ($user && $user->hasAnyRole(['super_admin', 'Dosen'])) {
            return parent::getEloquentQuery();
        }

        return static::applyUserScope(parent::getEloquentQuery());
    }

    protected static function applyUserScope(Builder $query): Builder
    {
        if (filament()->auth()->check()) {
            $user = filament()->auth()->user();
            if (!$user->hasRole('super_admin')) {
                return $query->where('user_id', $user->id);
            }
        }
        return $query;
    }
}