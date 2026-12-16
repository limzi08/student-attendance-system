<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UsersImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $rowCount = 0;

    public function model(array $row)
    {
        $this->rowCount++;

        return new User([
            'name'     => $row['nama'] ?? $row['name'] ?? null,
            'email'    => $row['email'],
            // password default, bisa disesuaikan
            'password' => Hash::make($row['password'] ?? 'password123'),
            // tambahkan kolom lain jika ada (misal: role, no_hp, dll)
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'name'  => 'required|string|max:255',
            // password tidak wajib, karena pakai default
        ];
    }

    public function getRowCount(): int
    {
        return $this->rowCount;
    }
}