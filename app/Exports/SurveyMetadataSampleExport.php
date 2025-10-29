<?php

namespace App\Exports;

use App\Models\MetadataField;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SurveyMetadataSampleExport implements FromArray, WithHeadings
{
    protected $surveyId;

    public function __construct($surveyId)
    {
        $this->surveyId = $surveyId;
    }

    public function headings(): array
    {
        $meta = MetadataField::where('survey_id', $this->surveyId)->first();

        if (!$meta) {
            return ['No metadata fields found for this survey'];
        }

        $headers = [];

        if ($meta->key_field_1) $headers[] = $meta->key_field_1;
        if ($meta->key_field_2) $headers[] = $meta->key_field_2;


        foreach (range(1, 5) as $i) {
            $field = $meta->{"filter_$i"};
            if ($field) $headers[] = $field;
        }

        foreach (range(1, 15) as $i) {
            $field = $meta->{"meta_$i"};
            if ($field) $headers[] = $field;
        }

        return $headers ?: ['No headers defined'];
    }

    public function array(): array
    {

        return [[]];
    }
}
