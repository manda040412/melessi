<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class BakingClass extends Model
{
    protected $table = 'baking_classes';

    protected $fillable = [
        'title', 'class_date', 'start_time', 'end_time', 'price',
        'status', 'description', 'includes', 'image_path',
    ];

    protected $hidden = ['image_path'];
    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'class_date' => 'date:Y-m-d',
            'includes' => 'array',
            'price' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image_path);
    }
}
