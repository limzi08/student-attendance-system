<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendancesExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;

    public function __construct($query = null)
    {
       // Jika query diberikan, kita gunakan dan tambahkan eager loading
        if ($query) {
            $this->query = $query->with(['user', 'company']);
        } else {
            $this->query = Attendance::with(['user', 'company']);
        }
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Nama Pengguna',
            'Tanggal Kehadiran',
            'Waktu Masuk',
            'Foto Masuk',
            'Waktu Keluar',
            'Foto Keluar',
            'Status',
            'Mata Kuliah',
            'Metode Presensi',
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->user->name ?? '',
            $attendance->attendance_date,
            $attendance->check_in_time,
            $attendance->check_in_photo,
            $attendance->check_out_time,
            $attendance->check_out_photo,
            match ($attendance->status) {
                'on_time' => 'Tepat Waktu',
                'late'    => 'Terlambat',
                default   => $attendance->status,
            },
             $attendance->company?->name ?? '',  // <-- perbaikan
        $attendance->company?->require_geolocation ? 'Offline' : 'Online', // <-- perbaikan
        ];
    }
}