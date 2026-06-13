<?php

namespace App\Imports;

use App\Models\registrations;
use Maatwebsite\Excel\Concerns\ToModel;

class registrationImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new registrations([
            'coaching_program_id' => $row[0],
            'full_name' => $row[1],
            'email' => $row[2],
            'phone' => $row[3],
            'message' => $row[4],
        ]);
    }
}
