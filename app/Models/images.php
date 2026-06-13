<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'gallery_id',
    'cms_id',
    'about_id',
    'coaches_id',
    'coaching_program_id',
    'games_id',
    'special_id',
    'image',
])]
class images extends Model
{
    public function gallery()
    {
        return $this->belongsTo(galleries::class);
    }

    public function about()
    {
        return $this->belongsTo(about::class);
    }
    public function cms()
    {
        return $this->belongsTo(CMS::class, 'cms_id');
    }
    public function coaches()
    {
        return $this->belongsTo(coaches::class);
    }
    public function coaching_programs()
    {
        return $this->belongsTo(coaching_programs::class);
    }
    public function games()
    {
        return $this->belongsTo(games::class);
    }
    public function specials()
    {
        return $this->belongsTo(special::class);
    }
}
