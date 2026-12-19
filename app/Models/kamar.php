<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kamar extends Model
{
    protected $table = 'kamars';

    protected $fillable = [
        'nama',
        'tipe',
        'lokasi',
        'fasilitas',
        'harga',
        'rating',
        'foto',
    ];
}
