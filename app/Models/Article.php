<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'source_id',
        'category_id',
        'title',
        'slug',
        'url',
        'url_hash',
        'description',
        'author',
        'published_at',
        'raw_data',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'raw_data' => 'array',
    ];

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
