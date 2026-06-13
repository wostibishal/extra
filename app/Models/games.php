<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'game_name',
    'game_date',
    'cup_name',
    'team1',
    'team2',
    'score',
    'description',
    'location',
    'time',
    'is_completed'
])]
class games extends Model
{
    protected $casts = [
        'game_date' => 'date',
        'time' => 'datetime'
    ];

    public function image()
    {
        return $this->hasOne(images::class);
    }
}
