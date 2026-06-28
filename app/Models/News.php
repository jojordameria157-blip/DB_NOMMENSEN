<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class News extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image',
        'users_id',
        'slug',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}