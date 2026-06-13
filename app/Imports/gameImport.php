<?php

namespace App\Imports;

use App\Models\games;
use Maatwebsite\Excel\Concerns\ToModel;

class gameImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new games([
            'game_name' => $row[0],
            'game_date' => $row[1],
            'cup_name' => $row[2],
            'team1' => $row[3],
            'team2' => $row[4],
            'score' => $row[5],
            'description' => $row[6],
            'location' => $row[7],
            'time' => $row[8],
            'is_completed' => $row[9]
        ]);
    }
}
