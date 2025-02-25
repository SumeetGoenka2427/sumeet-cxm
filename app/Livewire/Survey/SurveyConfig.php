<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class SurveyConfig extends Component
{

    public string $fontColor = '#000000';
    public string $font = 'Arial';
    public string $buttonColor = '#007bff';

    public array $fontOptions = ['Arial', 'Verdana', 'Times New Roman', 'Courier New', 'Georgia', 'Comic Sans MS', 'Trebuchet MS', 'Impact'];
    public array $colorOptions = ['#000000', '#FF5733', '#33FF57', '#3357FF', '#FFC300', '#C70039', '#900C3F', '#581845'];

    public function updated($property)
    {
        $this->dispatch('surveyUpdated', [
            'font' => $this->font,
            'fontColor' => $this->fontColor,
            'buttonColor' => $this->buttonColor,
        ]);
    }

    public function render()
    {
        return view('livewire.survey.survey-config');
    }
}
