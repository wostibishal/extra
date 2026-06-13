<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\images;

#[Fillable([
    'title',
    'description',
    'event_date',
    'thumbnail'
])]

class galleries extends Model
{
    public function images()
    {
        return $this->hasMany(images::class, 'gallery_id');
    }
}
