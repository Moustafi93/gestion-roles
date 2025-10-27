<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    //
    protected $fillable = [
        'nom',
        'code',
        'adresse',
        'contact',
        'microfinance_id',
        'is_active',
        'created_by',
        'updated_by',

    ];

     public function microfinance()
    {
        return $this->belongsTo(Microfinance::class);
    }
}
