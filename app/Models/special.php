<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'age_group', 'day', 'from', 'to', 'tag', 'about_event', 'button', 'is_completed'])]
class special extends Model
{
    protected $casts = [
        'day' => 'date',
        'from' => 'datetime',
        'to' => 'datetime',
    ];

    public function image()
    {
        return $this->hasOne(images::class);
    }
}
