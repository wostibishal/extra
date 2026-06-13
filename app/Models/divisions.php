<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'name',
    'divisions_id',
    'coaching_program_id'

])]
class divisions extends Model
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
            'coaching_program_division',
            'divisions_id',
            'coaching_program_id'
        );
    }
}
