<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Company;

class CheckOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();
        $companyId = $this->input('company_id');
        $company = $companyId ? Company::find($companyId) : null;

        $requireGeo = $company ? (bool) $company->require_geolocation : false;
        $requirePhoto = $company ? (bool) $company->require_liveness : false;

        return [
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
                function ($attribute, $value, $fail) use ($user) {
                    if (!$user->companies()->where('companies.id', $value)->exists()) {
                        $fail('Anda tidak terdaftar di mata kuliah ini.');
                    }
                },
            ],
            'latitude' => $requireGeo ? 'required|numeric' : 'nullable|numeric',
            'longitude' => $requireGeo ? 'required|numeric' : 'nullable|numeric',
          'photo' => $requirePhoto ? ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'] 
          : ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'company_id.required' => 'Mata kuliah harus dipilih.',
            'company_id.exists' => 'Mata kuliah tidak valid.',
            'latitude.required' => 'Lokasi wajib diisi.',
            'longitude.required' => 'Lokasi wajib diisi.',
            'photo.required' => 'Foto selfie wajib diambil.',
            'photo.image' => 'Foto harus berupa file gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}