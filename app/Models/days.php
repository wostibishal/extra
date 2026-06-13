<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('day', 'days_id', 'coaching_program_day')]
class days extends Model
{
    // public function coaching_programs()
    // {
    //     return $this->belongsToMany(
    //         coaching_programs::class,
    //         'coaching_program_id',
    //     );
    // }
    public function coaching_programs()
    {
        return $this->belongsToMany(
            coaching_programs::class,
            'coaching_program_day',
            'days_id',
            'coaching_program_id'
        );
    }
}
