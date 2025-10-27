<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Microfinance extends Model
{
    // use SoftDeletes;

    protected $fillable = [
        'nom',
        'adresse',
        'contact',
        'is_active',
        'created_by',
        'updated_by'

    ];

    public function agences()
    {
        return $this->hasMany(Agence::class);
    }
}

