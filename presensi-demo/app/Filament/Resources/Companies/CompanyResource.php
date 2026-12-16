<?php

namespace App\Filament\Resources\Companies;

use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Schemas\CompanyForm;

use App\Models\Company;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $recordTitleAttribute = 'no';

    protected static ?string $pluralLabel = 'Mata Kuliah';
    
    public static function form(Schema $schema): Schema
    {
        return CompanyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        //return CompaniesTable::configure($table);
        return $table
        ->columns([
            TextColumn::make('name')
                ->label('Mata Kuliah & Semester') 
                ->searchable()
                ->sortable(),
            TextColumn::make('address')
                ->label('Ruang')
                ->wrap()
                ->searchable(),
            TextColumn::make('latitude')
                ->label('Lintang')
                ->wrap()
                ->searchable(),
            TextColumn::make('longitude')
                ->label('Bujur')
                ->wrap()
                ->searchable(),
            TextColumn::make('radius')
                ->wrap()
                ->searchable(),
            TextColumn::make('work_start_time')
                ->label('Jam Mulai Kuliah')
                ->wrap()
                ->searchable(),
            TextColumn::make('work_end_time')
                ->label('Jam Selesai Kuliah')
                ->wrap()
                ->searchable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->label('Hapus Mata Kuliah'),
                ]),
            
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompanies::route('/'),
            'create' => CreateCompany::route('/create'),
            'edit' => EditCompany::route('/{record}/edit'),
        ];
    }
}
