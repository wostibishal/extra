<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([ 'title', 'description'])]
class about extends Model
{
  public function image()
  {
    return $this->hasOne(images::class);
  }
}
