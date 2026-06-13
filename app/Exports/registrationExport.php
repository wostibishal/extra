<?php

namespace App\Exports;

use App\Models\registrations;
use Maatwebsite\Excel\Concerns\FromCollection;

class registrationExport implements FromCollection
{
    public $column = [
        'coaching_program_id',
        'full_name',
        'email',
        'phone',
        'message',
    ];
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return registrations::all($this->column);
    }
}
