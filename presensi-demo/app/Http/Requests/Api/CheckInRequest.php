<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Company;

class CheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();
        
        $companyId = $this->company_id ?? $this->input('company_id');
        $company = $companyId ? Company::find($companyId) : null;
        
        $requireGeo = $company ? (bool)$company->require_geolocation : false;
        $requirePhoto = $company ? (bool)$company->require_liveness : false;
        
        return [
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
                function ($attribute, $value, $fail) use ($user) {
                    if (!$user) {
                        return $fail('User tidak terdeteksi (Gagal Auth/Sanctum).');
                    }

        // Ambil semua ID mata kuliah yang terhubung dengan mahasiswa ini
        $userCompanyIds = $user->companies()->pluck('companies.id')->toArray();

        // Cari tahu apakah ID yang dipilih ada di dalam array tersebut
        if (!in_array($value, $userCompanyIds)) {
            // Kita tampilin ID yang kamu pilih vs ID yang kamu miliki di DB agar jelas
            $availableIds = implode(', ', $userCompanyIds) ?: 'Kosong';
            $fail("Anda tidak terdaftar di mata kuliah ini. (Memilih ID: {$value}, Terdaftar di ID: {$availableIds})");
        }
    },
],
            'latitude' => $requireGeo ? ['required', 'numeric'] : ['nullable', 'numeric'],
            'longitude' => $requireGeo ? ['required', 'numeric'] : ['nullable', 'numeric'],
             'photo' => $requirePhoto ? ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'] : ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],

        ];
    }

    public function messages(): array
    {
        return [
        'company_id.required' => 'Mata kuliah wajib dipilih.',
        'company_id.exists' => 'Mata kuliah tidak valid.',
        'latitude.required' => 'Latitude wajib diisi.',
        'latitude.numeric' => 'Latitude harus berupa angka.',
        'longitude.required' => 'Longitude wajib diisi.',
        'longitude.numeric' => 'Longitude harus berupa angka.',
        'photo.required' => 'Foto selfie/liveness wajib diambil.',
        ];
    }
}