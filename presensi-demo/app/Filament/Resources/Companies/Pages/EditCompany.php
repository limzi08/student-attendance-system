<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;
    protected static ?string $title = 'Edit Mata Kuliah';
    protected static ?string $navigationLabel = 'Edit Mata Kuliah';
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
            ->label('Hapus Mata Kuliah'),
        ];
    }
}
