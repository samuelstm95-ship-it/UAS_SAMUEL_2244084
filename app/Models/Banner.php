<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $guarded = []; // Izinkan semua kolom diisi

    protected $casts = [
        'is_active' => 'boolean', // Pastikan ini dianggap true/false
    ];
}