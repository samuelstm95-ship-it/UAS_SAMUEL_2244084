<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import ini penting

class Post extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    // Fungsi Relasi ke CategoryBlog
    public function categoryBlog(): BelongsTo
    {
        return $this->belongsTo(CategoryBlog::class);
    }
}