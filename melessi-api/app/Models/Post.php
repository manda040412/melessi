<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'type', 'title', 'slug', 'excerpt', 'body', 'items',
        'image_path', 'is_published', 'published_at',
    ];

    protected $hidden = ['image_path'];
    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_published' => 'boolean',
            'published_at' => 'date:Y-m-d',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image_path);
    }
}
