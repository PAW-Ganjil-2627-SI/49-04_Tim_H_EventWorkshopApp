<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'keahlian',
        'institusi',
        'portofolio',
    ];
}
