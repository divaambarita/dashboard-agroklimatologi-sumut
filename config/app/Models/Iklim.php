<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iklim extends Model
{
    use HasFactory;

    protected $table = 'iklim'; // Nama tabel di database Anda

    protected $fillable = [
        'tanggal', 'kabupaten', 'curah_hujan', 'suhu', 'kelembapan', 'lat', 'lng', 'wilayah'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
