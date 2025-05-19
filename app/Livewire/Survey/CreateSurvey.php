<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Question;
use App\Models\Option;
use App\Models\Survey;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class CreateSurvey extends Component
{
    use WithFileUploads;

    public $surveyId;
    public $questions = [];
    public string $fontColor = '#000000';
    public string $font = 'Arial';
    public string $buttonColor = '#007bff';

    protected $listeners = [
        'surveyUpdated' => 'updateSurveyStyles',
        'question-added' => 'addQuestion',
    ];

    public $suggestedQuestions = [
        'nps' => ['How likely are you to recommend us to a friend or colleague?'],
        'mcq' => ['Which of the following services have you used?'],
        'radio' => ['How satisfied are you with our service?'],
        'rating' => ['Rate your overall experience.'],
        'matrix' => ['Evaluate the following aspects of our service.'],
        'input' => ['What is your name?'],
        'file' => ['Please upload your resume.'],
        'text' => ['Please share your feedback.'],
        'datetime' => ['When would you prefer the appointment?'],
    ];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;

        $survey = Survey::with('questions.options')->findOrFail($surveyId);

        $this->font = $survey->font ?? 'Arial';
        $this->fontColor = $survey->text_color ?? '#000000';
        $this->buttonColor = $survey->button_color ?? '#007bff';

        $this->questions = $survey->questions->map(function ($question) {
            $q = [
                'id' => $question->id,
                'type' => $question->type,
                'question_text' => $question->question,
            ];

            if (in_array($question->type, ['mcq', 'radio'])) {
                $q['options'] = $question->options->map(function ($option) {
                    return [
                        'text' => $option->option,
                        'image' => $option->image ? asset('storage/' . $option->image) : null,
                    ];
                })->toArray();
            }

            if ($question->type === 'rating') {
                $q['rating_scale'] = $question->scale ?? 5;
                $q['rating_design'] = $question->design ?? 'buttons';
            }

            if ($question->type === 'nps') {
                $q['rating_scale'] = $question->scale ?? 10;
                $q['rating_design'] = $question->design ?? false;
            }

            if ($question->type === 'matrix') {
                $q['rows'] = ['Row 1', 'Row 2'];
                $q['columns'] = ['Column 1', 'Column 2'];
            }

            if ($question->type === 'datetime') {
                $q['datetime'] = now()->format('Y-m-d\TH:i');
            }

            if ($question->type === 'input') {
                $q['input'] = '';
            }

            if ($question->type === 'text') {
                $q['text'] = '';
            }

            return $q;
        })->toArray();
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
            'question_text' => $this->suggestedQuestions[$type][0] ?? '',
        ];

        if (in_array($type, ['mcq', 'radio'])) {
            $question['options'] = [
                ['text' => '', 'image' => null],
                ['text' => '', 'image' => null],
            ];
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

    public function addOption($questionIndex)
    {
        $this->questions[$questionIndex]['options'][] = ['text' => '', 'image' => null];
    }

    public function removeOption($questionIndex, $optionIndex)
    {
        unset($this->questions[$questionIndex]['options'][$optionIndex]);
        $this->questions[$questionIndex]['options'] = array_values($this->questions[$questionIndex]['options']);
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

    public function updateNPSReverseRating($index, $value)
    {
        $this->questions[$index]['rating_design'] = (bool) $value;
        $this->dispatch('updateNPSReverseRating', index: $index, value: (bool) $value);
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
            $question = isset($q['id']) ? Question::find($q['id']) : null;

            if ($question) {
                $question->update([
                    'type' => $q['type'],
                    'question' => $q['question_text'],
                    'scale' => $q['rating_scale'] ?? null,
                    'design' => $q['rating_design'] ?? null,
                ]);
            } else {
                $question = Question::create([
                    'survey_id' => $this->surveyId,
                    'type' => $q['type'],
                    'question' => $q['question_text'],
                    'scale' => $q['rating_scale'] ?? null,
                    'design' => $q['rating_design'] ?? null,
                    'slug' => Str::uuid(),
                ]);
            }

            if (in_array($q['type'], ['mcq', 'radio'])) {
                $existingOptions = $question->options()->pluck('id', 'option')->toArray();

                foreach ($q['options'] as $option) {
                    $imagePath = null;

                    if (isset($option['image']) && is_object($option['image'])) {
                        $imagePath = $option['image']->store('survey-options', 'public');
                    }

                    if (isset($existingOptions[$option['text']])) {
                        Option::where('id', $existingOptions[$option['text']])->update([
                            'image' => $imagePath,
                        ]);
                        unset($existingOptions[$option['text']]);
                    } else {
                        Option::create([
                            'question_id' => $question->id,
                            'option' => $option['text'] ?? '',
                            'image' => $imagePath,
                        ]);
                    }
                }

                if (!empty($existingOptions)) {
                    Option::whereIn('id', array_values($existingOptions))->delete();
                }
            }

            if ($q['type'] === 'matrix') {
                $question->options()->whereIn('option_type', ['row', 'column'])->delete();

                foreach ($q['rows'] as $row) {
                    Option::create([
                        'question_id' => $question->id,
                        'option' => $row,
                        'option_type' => 'row',
                    ]);
                }

                foreach ($q['columns'] as $col) {
                    Option::create([
                        'question_id' => $question->id,
                        'option' => $col,
                        'option_type' => 'column',
                    ]);
                }
            }
        }

        // Save survey appearance settings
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
