<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'title',
    'description',
    'tag',
    'time',
    'fee',
    'capacity',
    'is_filled'
])]
class coaching_programs extends Model
{
    public function days()
    {
        return $this->belongsToMany(
            days::class,
            'coaching_program_day',
            'coaching_program_id',
            'days_id'
        );
    }

    public function divisions()
    {
        return $this->belongsToMany(
            divisions::class,
            'coaching_program_division',
            'coaching_program_id',
            'divisions_id'
        );
    }

    public function image()
    {
        return $this->hasOne(images::class, 'coaching_program_id');
    }
}
