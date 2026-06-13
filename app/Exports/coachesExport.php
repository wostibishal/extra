<?php

namespace App\Exports;

use App\Models\coaches;
use Maatwebsite\Excel\Concerns\FromCollection;

class coachesExport implements FromCollection
{
    public $column = ['name', 'title', 'description', 'tag'];
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return coaches::all($this->column);
    }
}
