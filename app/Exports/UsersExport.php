<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsersExport implements FromCollection
{
    public $columns = ['name', 'email', 'role'];

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return User::all($this->columns);
    }
}
