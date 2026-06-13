<?php

namespace App\Exports;

use App\Models\Cms;
use Maatwebsite\Excel\Concerns\FromCollection;

class CmsExport implements FromCollection
{
    public $column = ['title', 'description', 'type'];
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Cms::all($this->column);
    }
}
