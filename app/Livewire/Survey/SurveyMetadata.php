<?php

namespace App\Livewire\Survey;

use App\Exports\SurveyMetadataSampleExport;
use Livewire\Component;
use App\Models\MetadataField;
use Maatwebsite\Excel\Facades\Excel;

class SurveyMetadata extends Component
{
    public $surveyId;

    public $keyFields = [
        ['key_field_1' => '', 'key_field_2' => ''],
    ];

    public $filterFields = [
        ['filter_1' => '', 'filter_2' => '', 'filter_3' => '', 'filter_4' => '', 'filter_5' => ''],
    ];

    public $customFields = [''];
    public $remaining = 14;
    public $hasMetadata = false;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->loadSavedData();
    }

    public function loadSavedData()
    {
        $meta = MetadataField::where('survey_id', $this->surveyId)->first();
        $this->hasMetadata = (bool) $meta;

        if ($meta) {
            $this->keyFields = [[
                'key_field_1' => $meta->key_field_1,
                'key_field_2' => $meta->key_field_2,
            ]];

            $this->filterFields = [[
                'filter_1' => $meta->filter_1,
                'filter_2' => $meta->filter_2,
                'filter_3' => $meta->filter_3,
                'filter_4' => $meta->filter_4,
                'filter_5' => $meta->filter_5,
            ]];

            $this->customFields = [
                $meta->meta_1,
                $meta->meta_2,
                $meta->meta_3,
                $meta->meta_4,
                $meta->meta_5,
                $meta->meta_6,
                $meta->meta_7,
                $meta->meta_8,
                $meta->meta_9,
                $meta->meta_10,
                $meta->meta_11,
                $meta->meta_12,
                $meta->meta_13,
                $meta->meta_14,
                $meta->meta_15,
            ];

            $this->customFields = array_filter($this->customFields, fn($v) => !is_null($v) && $v !== '');
        }

        $this->remaining = 15 - count($this->customFields);
        if (empty($this->customFields)) $this->customFields = [''];
    }

    public function addCustomField()
    {
        if (count($this->customFields) < 15) {
            $this->customFields[] = '';
            $this->remaining = 15 - count($this->customFields);
        }
    }

    public function saveAll()
    {

        $metaData = [
            'survey_id' => $this->surveyId,
            'key_field_1' => $this->keyFields[0]['key_field_1'] ?? '',
            'key_field_2' => $this->keyFields[0]['key_field_2'] ?? '',
            'filter_1' => $this->filterFields[0]['filter_1'] ?? '',
            'filter_2' => $this->filterFields[0]['filter_2'] ?? '',
            'filter_3' => $this->filterFields[0]['filter_3'] ?? '',
            'filter_4' => $this->filterFields[0]['filter_4'] ?? '',
            'filter_5' => $this->filterFields[0]['filter_5'] ?? '',
        ];

        foreach (range(1, 15) as $i) {
            $metaData["meta_$i"] = $this->customFields[$i - 1] ?? null;
        }

        MetadataField::updateOrCreate(['survey_id' => $this->surveyId], $metaData);
        $this->hasMetadata = true;
        $this->js("toastr.success('Survey metadata saved successfully!')");
    }

    public function downloadSample()
    {
        return Excel::download(new SurveyMetadataSampleExport($this->surveyId), 'survey_metadata_sample.xlsx');
    }

    public function render()
    {
        return view('livewire.survey.survey-metadata');
    }
}
