<?php

namespace App\Models;

use App\Models\Status as StatusEnum;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Sector;
class Calls extends Model
{
    protected $table = 'calls';

    protected $fillable = [
        'id',
        'sector_id',
        'user_id',
        'description',
        'status',
        'created_at'
    ];

    protected $casts = [
        'status' => StatusEnum::class,
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->hasMany(User::class, "id", "userId");
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class, "id", "sectorId");
    }
}
