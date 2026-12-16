<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $recordTitleAttribute = 'no';
    protected static ?string $pluralLabel = 'Pengguna';

    public static function form(Schema $schema): Schema
    {
        $user = filament()->auth()->user();

        // Jika user adalah mahasiswa, hanya tampilkan profile_photo dan password
        if ($user && $user->hasRole('Mahasiswa')) {
            return $schema->schema([
                FileUpload::make('profile_photo')
                    ->label('Foto Profil')
                    ->disk('public')
                    ->image()
                    ->avatar()
                    ->directory('profile_photos')
                    ->maxSize(2048)
                    ->columnSpanFull(),
                TextInput::make('password')
                    ->label('Password Baru')
                    ->password()
                    ->minLength(8)
                    ->confirmed()
                    ->helperText('Kosongkan jika tidak ingin mengubah password'),
                TextInput::make('password_confirmation')
                    ->label('Konfirmasi Password')
                    ->password(),
                TextInput::make('name')
                    ->label('Nama Lengkap'),
                    
                TextInput::make('email')
                    ->label('Email'),
                TextInput::make('employee_id')
                    ->label('NIM'),
                TextInput::make('phone')
                    ->label('No. HP'),

            ]);
        }

        // Selain mahasiswa, gunakan form lengkap
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        $table = UsersTable::configure($table);

        $user = filament()->auth()->user();
        $isMahasiswa = $user && $user->hasRole('Mahasiswa');

        if ($isMahasiswa) {
            // Sembunyikan tombol import dan bulk actions
            $table->headerActions([]);
            $table->bulkActions([]);
        } else {
            // Admin/dosen: tambahkan tombol import
            $table->headerActions([
                Action::make('importUsers')
                    ->label('Import Pengguna')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('success')
                    ->form([
                        FileUpload::make('file')
                            ->label('File Excel')
                            ->acceptedFileTypes([
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-excel',
                            ])
                            ->required()
                            ->maxSize(2048),
                    ])
                    ->action(function (array $data) {
                        try {
                            $import = new UsersImport();
                            Excel::import($import, $data['file']);

                            Notification::make()
                                ->title('Import berhasil!')
                                ->body($import->getRowCount() . ' pengguna berhasil diimpor.')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Import gagal')
                                ->body('Terjadi kesalahan: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ]);
        }

        return $table;
    }

    public static function getEloquentQuery(): Builder
    {
        $user = filament()->auth()->user();

        if ($user && $user->hasRole('Mahasiswa')) {
            return parent::getEloquentQuery()->where('id', $user->id);
        }

        return parent::getEloquentQuery();
    }

    public static function canCreate(): bool
    {
        $user = filament()->auth()->user();
        return $user && !$user->hasRole('Mahasiswa');
    }

    public static function canDeleteAny(): bool
    {
        $user = filament()->auth()->user();
        return $user && !$user->hasRole('Mahasiswa');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}