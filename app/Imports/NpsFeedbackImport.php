<?php

namespace App\Imports;

use App\Models\NpsFeedback;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NpsFeedbackImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new NpsFeedback([
            'nps'              => $row['nps'],
            'remark'           => $row['remark'],
            'category'         => $row['category'],
            'keywords'         => $row['keywords'],
            'sentiment'        => $row['sentiment'],
            'priority'         => $row['priority'],
            'emotion'          => $row['emotion'],
            'observation'      => $row['observation'],
            'recommendation'   => $row['recommendation'],
            'confidence_score' => $row['confidence_score'],
        ]);
    }
}
