<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Calls;

class Sector extends Model
{
    protected $table = 'sector';

    protected $fillable = [
        'name'
    ];

    public function calls()
    {
        return $this->hasMany(Calls::class);
    }
}
