<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'coaching_program_id',
    'full_name',
    'email',
    'phone',
    'message',
])]

class registrations extends Model
{


    public function coachingProgram()
    {
        return $this->belongsTo(coaching_programs::class);
    }
}
