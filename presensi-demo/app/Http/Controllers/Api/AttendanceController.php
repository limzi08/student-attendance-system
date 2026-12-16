<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Api\CheckInRequest;
use App\Http\Requests\Api\CheckOutRequest;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
//     public function checkIn(CheckInRequest $request): JsonResponse
// {
//     $user = $request->user();
//     $today = Carbon::today();

//     // Cek apakah sudah check-in hari ini untuk mata kuliah ini
//     $existingAttendance = Attendance::where('user_id', $user->id)
//         ->whereDate('check_in_time', $today)
//         ->where('company_id', $request->company_id)
//         ->first();

//     if ($existingAttendance) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Anda sudah check-in hari ini untuk mata kuliah ini.'
//         ], 400);
//     }

//     // Cek company
//     $company = Company::findOrFail($request->company_id);

//     // Validasi geolokasi jika diperlukan
//     if ($company->require_geolocation) {
//         $distance = $this->calculateDistance(
//             $request->latitude,
//             $request->longitude,
//             $company->latitude,
//             $company->longitude
//         );

//         if ($distance > $company->radius) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Anda berada di luar radius presensi. Jarak: ' . round($distance, 2) . ' meter.'
//             ], 422);
//         }
//     }

//     // 🔥 Proses foto base64 (bukan file upload)
//     $photoPath = null;
//     if ($request->has('photo') && $request->photo) {
//         $photoData = base64_decode($request->photo);
//         if ($photoData === false) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Format foto tidak valid.'
//             ], 400);
//         }
//         $fileName = 'attendance_' . time() . '_' . uniqid() . '.jpg';
//         $path = 'attendances/' . $today->format('Y/m') . '/' . $fileName;
//         Storage::disk('public')->put($path, $photoData);
//         $photoPath = $path;
//     } elseif ($company->require_liveness) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Foto selfie wajib diambil.'
//         ], 400);
//     }

//     // Hitung status on_time atau late
//     $now = Carbon::now();
//     $workStartTime = Carbon::parse((string)$company->work_start_time);
//     $status = $now->gt($workStartTime->setDate($now->year, $now->month, $now->day)) ? 'late' : 'on_time';

//     // Simpan attendance
//     $attendance = Attendance::create([
//         'user_id' => $user->id,
//         'company_id' => $company->id,
//         'attendance_date' => $today,
//         'check_in_time' => $now,
//         'check_in_latitude' => $request->latitude,
//         'check_in_longitude' => $request->longitude,
//         'check_in_photo' => $photoPath,
//         'status' => $status,
//     ]);

//     $message = $status === 'late' ? 'Check-in berhasil, tetapi Anda terlambat.' : 'Check-in berhasil tepat waktu.';

//     return response()->json([
//         'success' => true,
//         'data' => $attendance,
//         'message' => $message
//     ]);
// }
public function checkIn(CheckInRequest $request): JsonResponse
{
    DB::beginTransaction();

    try {
        $user = $request->user();
        $today = Carbon::today();

        // Cek duplikat untuk mata kuliah yang sama
        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('check_in_time', $today)
            ->where('company_id', $request->company_id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah presensi hari ini untuk mata kuliah ini.'
            ], 400);
        }

        $company = Company::find($request->company_id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Mata kuliah tidak ditemukan.'
            ], 404);
        }

        // Validasi geolokasi jika diwajibkan
        if ($company->require_geolocation) {
            if (!$request->latitude || !$request->longitude) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lokasi tidak ditemukan.'
                ], 422);
            }

            $distance = $this->calculateDistance(
                $request->latitude,
                $request->longitude,
                $company->latitude,
                $company->longitude
            );

            if ($distance > $company->radius) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda di luar radius presensi. Jarak: ' . round($distance, 2) . ' meter.'
                ], 422);
            }
        }

        // Proses foto (upload file)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            if ($file->isValid()) {
                $photoPath = $file->store('attendances/' . $today->format('Y/m'), 'public');
                if (!$photoPath) {
                    Log::error('Gagal menyimpan foto.');
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal menyimpan foto.'
                    ], 500);
                }
            } else {
                Log::error('File photo tidak valid.');
                return response()->json([
                    'success' => false,
                    'message' => 'File foto rusak.'
                ], 400);
            }
        } elseif ($company->require_liveness || $company->require_face_recognition) {
            return response()->json([
                'success' => false,
                'message' => 'Foto selfie wajib diambil.'
            ], 400);
        }

        // Hitung status (on_time / late)
        $now = Carbon::now();
        $workStart = Carbon::parse($company->work_start_time);
        $status = $now->gt($workStart->setDate($now->year, $now->month, $now->day)) ? 'late' : 'on_time';

        // Siapkan data
        $attendanceData = [
            'user_id' => $user->id,
            'company_id' => $company->id,
            'attendance_date' => $today->toDateString(),
            'check_in_time' => $now->toDateTimeString(),
            'check_in_latitude' => $request->latitude,
            'check_in_longitude' => $request->longitude,
            'check_in_photo' => $photoPath,
            'status' => $status,
        ];

        Log::info('Menyimpan attendance:', $attendanceData);

        $attendance = Attendance::create($attendanceData);

        if (!$attendance) {
            throw new \Exception('Gagal menyimpan attendance.');
        }

        DB::commit();

        $message = $status === 'late' ? 'Check-in berhasil, tetapi terlambat.' : 'Check-in berhasil tepat waktu.';
        return response()->json([
            'success' => true,
            'data' => $attendance,
            'message' => $message
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Check-in error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
}

//     public function checkOut(CheckOutRequest $request): JsonResponse
// {
//     try {
//         $user = $request->user();
//         $today = Carbon::today();

//         $attendance = Attendance::where('user_id', $user->id)
//             ->whereDate('attendance_date', $today)
//             ->where('company_id', $request->company_id)
//             ->first();

//         if (!$attendance) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Anda belum check-in hari ini.'
//             ], 400);
//         }

//         $company = Company::findOrFail($request->company_id);

//         if ($company->require_geolocation) {
//             $distance = $this->calculateDistance(
//                 $request->latitude,
//                 $request->longitude,
//                 $company->latitude,
//                 $company->longitude
//             );

//             if ($distance > $company->radius) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Anda berada di luar radius checkout. Jarak: ' . round($distance, 2) . ' meter.'
//                 ], 422);
//             }
//         }

//         // 🔥 Proses foto base64 (bukan file upload)
//         $photoPath = null;
//         if ($request->has('photo') && $request->photo) {
//             $photoData = base64_decode($request->photo);
//             if ($photoData !== false) {
//                 $fileName = 'attendance_' . time() . '_' . uniqid() . '.jpg';
//                 $path = 'attendances/' . $today->format('Y/m') . '/' . $fileName;
//                 Storage::disk('public')->put($path, $photoData);
//                 $photoPath = $path;
//             }
//         }

//         $attendance->update([
//             'check_out_time' => Carbon::now(),
//             'check_out_latitude' => $request->latitude,
//             'check_out_longitude' => $request->longitude,
//             'check_out_photo' => $photoPath,
//         ]);

//         return response()->json([
//             'success' => true,
//             'data' => $attendance->fresh(),
//             'message' => 'Keluar Kelas Berhasil.'
//         ]);
//     } catch (\Exception $e) {
//         \Log::error('Checkout error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
//         return response()->json([
//             'success' => false,
//             'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
//         ], 500);
//     }
// }
public function checkOut(CheckOutRequest $request): JsonResponse
{
    DB::beginTransaction();

    try {
        $user = $request->user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->where('company_id', $request->company_id)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum check-in hari ini.'
            ], 400);
        }

        $company = Company::findOrFail($request->company_id);

        if ($company->require_geolocation) {
            $distance = $this->calculateDistance(
                $request->latitude,
                $request->longitude,
                $company->latitude,
                $company->longitude
            );

            if ($distance > $company->radius) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda berada di luar radius checkout. Jarak: ' . round($distance, 2) . ' meter.'
                ], 422);
            }
        }

        // 🔥 UBAH BAGIAN INI: Menggunakan penanganan File Upload (Bukan Base64 lagi)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            if ($file->isValid()) {
                $photoPath = $file->store('attendances/' . $today->format('Y/m'), 'public');
                if (!$photoPath) {
                    Log::error('Gagal menyimpan foto checkout.');
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal menyimpan foto.'
                    ], 500);
                }
            } else {
                Log::error('File photo checkout tidak valid.');
                return response()->json([
                    'success' => false,
                    'message' => 'File foto rusak.'
                ], 400);
            }
        } elseif ($company->require_liveness) {
            // Jika mata kuliah mewajibkan foto tapi aplikasi tidak mengirimkannya
            return response()->json([
                'success' => false,
                'message' => 'Foto selfie wajib diambil saat checkout.'
            ], 400);
        }

        // Simpan pembaruan data checkout
        $attendance->update([
            'check_out_time' => Carbon::now()->toDateTimeString(),
            'check_out_latitude' => $request->latitude,
            'check_out_longitude' => $request->longitude,
            'check_out_photo' => $photoPath, // Menyimpan path file yang benar ke database
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'data' => $attendance->fresh(),
            'message' => 'Keluar Kelas Berhasil.'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Checkout error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
}
    public function today(Request $request): JsonResponse
{
    $query = Attendance::where('user_id', $request->user()->id)
                ->whereDate('attendance_date', Carbon::today());

    if ($request->has('company_id')) {
        $query->where('company_id', $request->company_id);
    }

    $attendance = $query->first();

    return response()->json([
        'success' => true,
        'data' => $attendance,
        'message' => $attendance ? 'Data presensi hari ini ditemukan.' : 'Belum ada presensi hari ini.'
    ]);
}
    public function history(Request $request): JsonResponse
    {
        $month = $request->query('month', Carbon::now()->month);
        $year = $request->query('year', Carbon::now()->year);

        $start = Carbon::createFromDate((int)$year, (int) $month, 1)->startOfMonth();
        $today = Carbon::today()->startOfDay();
        $endOfMonth = $start->copy()->endOfMonth()->startOfDay();
        $isCurretMonth = ((int) $year === (int) $today->year) && ((int) $month === (int) $today->month);
        $end = $isCurretMonth ? $today : $endOfMonth;

        $attendances = Attendance::where('user_id', $request->user()->id)
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->orderBy('attendance_date', 'desc')
            ->get();

        $AttendanceMap = $attendances->keyBy(function ($item) {
            return Carbon::parse($item->attendance_date)->format('Y-m-d');
        });

        return response()->json([
            'success' => true,
            'data' => $attendances,
            'message' => 'Attendance history retrieved successfully.'
        ]);
    }

    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
            cos($lat1Rad) * cos($lat2Rad) *
            sin($deltaLon / 2) * sin($deltaLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

}
