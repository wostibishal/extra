<?php

namespace App\Imports;

use App\Models\Cms;
use Maatwebsite\Excel\Concerns\ToModel;

class CmsImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Cms([
            'title'     => $row[0],
            'description'    => $row[1],
            'type' => $row[2],
        ]);
    }
}
