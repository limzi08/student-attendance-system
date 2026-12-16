<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function profilPhoto(Request $request): JsonResponse
    {
        $user = $request->user();
        $photoUrl = null;
        $photoBase64 = null;

        if ($user && $user->profile_photo)  {
            $photoPath = ltrim($user->profile_photo, '/');
            $photoUrl = '/storage' . $photoPath;

            if (Storage::disk('public')->exists($photoPath)){
                $mimeType = Storage::disk('public')->mimeType($photoPath) ?? 'image/jpeg';
                $contents = Storage::disk('public')->get($photoPath);
                $photoBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($contents);
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'profile_photo_url' => $photoUrl,
                'profile_photo_base64' => $photoBase64,
            ],
            'message' => 'Profile photo retrieved successfully.',
        ]);
    }

public function companies(Request $request): JsonResponse
{
    // Ambil semua mata kuliah tanpa filter user
    $companies = \App\Models\Company::select(
        'id', 
        'name', 
        'address',
        'work_start_time',
        'work_end_time',
        'require_geolocation',)->get();

    return response()->json([
        'success' => true,
        'data' => $companies,
        'message' => 'Daftar semua mata kuliah berhasil diambil.'
    ]);
}
// public function companies(Request $request): JsonResponse
// {
//     $user = $request->user();

//     if (!$user) {
//         return response()->json([
//             'success' => false,
//             'message' => 'User tidak terautentikasi.'
//         ], 401);
//     }

//     // Ambil hanya mata kuliah yang terdaftar untuk user ini
//     $companies = $user->companies()
//         ->select('id', 'name', 'address', 'work_start_time', 'work_end_time', 'require_geolocation')
//         ->get();

//     return response()->json([
//         'success' => true,
//         'data' => $companies,
//         'message' => 'Daftar mata kuliah yang diambil berhasil diambil.'
//     ]);

// }
}
