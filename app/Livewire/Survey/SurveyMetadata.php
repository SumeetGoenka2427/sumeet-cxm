<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class SurveyMetadata extends Component
{
    public $keyFields = [
        ['key' => '', 'value' => ''],
    ];

    public $filterFields = [
        ['one' => '', 'two' => '', 'three' => '', 'four' => '', 'five' => ''],
    ];

    public $customFields = [''];
    public $remaining = 14;

    public function addCustomField()
    {
        if (count($this->customFields) < 15) {
            $this->customFields[] = '';
            $this->remaining = 15 - count($this->customFields);
        }
    }


    public function render()
    {
        return view('livewire.survey.survey-metadata');
    }
}
