<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Question;
use App\Models\Option;
use App\Models\Survey;
use Illuminate\Support\Str;

class CreateSurvey extends Component
{
    public $surveyId;
    public $questions = [];
    public string $fontColor = '#000000';
    public string $font = 'Arial';
    public string $buttonColor = '#007bff';

    protected $listeners = [
        'surveyUpdated' => 'updateSurveyStyles',
        'question-added' => 'addQuestion',
    ];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
    }

    public function updateSurveyStyles($data)
    {
        $this->font = $data['font'];
        $this->fontColor = $data['fontColor'];
        $this->buttonColor = $data['buttonColor'];
    }

    public function addQuestion($type)
    {
        $question = [
            'id' => uniqid(),
            'type' => $type,
            'question_text' => '',
        ];

        if (in_array($type, ['mcq', 'radio'])) {
            $question['options'] = ['', ''];
        }

        if ($type === 'rating') {
            $question['rating_scale'] = 5;
            $question['rating_design'] = 'buttons';
        }
        if ($type === 'matrix') {
            $question['rows'] = ['Row 1', 'Row 2'];
            $question['columns'] = ['Column 1', 'Column 2'];
        }

        if ($type === 'datetime') {
            $question['datetime'] = now()->format('Y-m-d\TH:i');
        }

        if ($type === 'nps') {
            $question['rating_scale'] = '1';
        }

        $this->questions[] = $question;
    }

    public function removeQuestion($index)
    {
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions);
    }

    public function addOption($index)
    {
        $this->questions[$index]['options'][] = '';
    }

    public function removeOption($index, $optionIndex)
    {
        unset($this->questions[$index]['options'][$optionIndex]);
        $this->questions[$index]['options'] = array_values($this->questions[$index]['options']);
    }

    public function updateRatingScale($index, $scale)
    {
        $this->questions[$index]['rating_scale'] = (int) $scale;
        $this->dispatch('updateRatingScale', index: $index, scale: (int) $scale);
    }

    public function updateRatingDesign($index, $value)
    {
        $this->questions[$index]['rating_design'] = $value;
        $this->dispatch('updateRatingDesign', index: $index, design: $value);
    }

    public function updateNPSScale($index, $scale)
    {
        $this->questions[$index]['rating_scale'] = (int) $scale;
        $this->dispatch('updateNPSScale', index: $index, scale: (int) $scale);
    }

    public function addMatrixRow($index)
    {
        $this->questions[$index]['rows'][] = '';
    }
    public function removeMatrixRow($index, $rowIndex)
    {
        unset($this->questions[$index]['rows'][$rowIndex]);
        $this->questions[$index]['rows'] = array_values($this->questions[$index]['rows']);
    }

    public function addMatrixColumn($index)
    {
        $this->questions[$index]['columns'][] = '';
    }

    public function removeMatrixColumn($index, $colIndex)
    {
        unset($this->questions[$index]['columns'][$colIndex]);
        $this->questions[$index]['columns'] = array_values($this->questions[$index]['columns']);
    }


    public function saveSurvey()
    {
        foreach ($this->questions as $q) {
            $question = Question::create([
                'survey_id' =>  $this->surveyId,
                'type' => $q['type'],
                'question' => $q['question_text'],
                'scale' => $q['rating_scale'] ?? null,
                'design' => $q['rating_design'] ?? null,
                'slug' => Str::uuid(),
            ]);

            if (in_array($q['type'], ['mcq', 'radio'])) {
                foreach ($q['options'] as $option) {
                    Option::create(['question_id' => $question->id, 'option' => $option]);
                }
            }
        }

        Survey::where('id', $this->surveyId)->update([
            'font' => $this->font,
            'text_color' => $this->fontColor,
            'button_color' => $this->buttonColor,
        ]);

        session()->flash('message', 'Survey questions saved successfully!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.survey.create-survey', ['questions' => $this->questions]);
    }
}
