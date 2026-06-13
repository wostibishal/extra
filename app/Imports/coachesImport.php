<?php

namespace App\Imports;

use App\Models\coaches;
use Maatwebsite\Excel\Concerns\ToModel;

class coachesImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new coaches([
            'name' => $row[0],
            'title' => $row[1],
            'description' => $row[2],
            'tag' => $row[3],
        ]);
    }
}
