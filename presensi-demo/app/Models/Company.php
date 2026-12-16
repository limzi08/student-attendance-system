<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'radius',
        'work_start_time',
        'work_end_time',
        'require_liveness',
        'require_geolocation',
        'require_face_recognition',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'radius' => 'integer',
            'work_start_time' => 'datetime:H:i',
            'work_end_time' => 'datetime:H:i',
            'require_liveness' => 'boolean',
            'require_geolocation' => 'boolean',
            'require_face_recognition' => 'boolean',
        ];
    }


    public function users(): BelongsToMany
    {
        //return $this->belongsToMany(User::class);
        return $this->belongsToMany(User::class, 'company_user', 'company_id', 'user_id');
    }
}
