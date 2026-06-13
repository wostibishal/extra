<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'title', 'description', 'tag'])]
class coaches extends Model
{
  public function image()
  {
    return $this->hasOne(images::class);
  }
}
