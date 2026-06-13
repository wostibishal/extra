<?php

namespace App\Exports;

use App\Models\games;
use Maatwebsite\Excel\Concerns\FromCollection;

class gameExport implements FromCollection
{
    public $columns = [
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
    ];
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return games::all($this->columns);
    }
}
