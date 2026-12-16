<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompany extends CreateRecord
{
    
    protected static string $resource = CompanyResource::class;
    protected static ?string $title = 'Buat Mata Kuliah';
    //protected static ?string $navigationLabel = 'Tambah Mata Kuliah';
}
