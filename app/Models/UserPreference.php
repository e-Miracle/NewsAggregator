<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'session_key',
        'selected_sources',
        'selected_categories',
        'selected_authors',
    ];

    protected $casts = [
        'selected_sources' => 'array',
        'selected_categories' => 'array',
        'selected_authors' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
