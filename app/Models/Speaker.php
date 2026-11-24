<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    // Kolom yang boleh diisi melalui form
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'keahlian',
        'institusi',
        'portofolio',
    ];
}
