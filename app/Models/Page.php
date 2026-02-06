<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $guarded = []; // Izinkan semua data disimpan

    protected $casts = [
        'is_published' => 'boolean',
    ];
}