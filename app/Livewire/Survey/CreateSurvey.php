<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Question;
use App\Models\Option;
use App\Models\Survey;
use App\Models\SurveyQuestionLogic;
use App\Models\SurveyQuestionsLanguage;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CreateSurvey extends Component
{
    use WithFileUploads;

    public $surveyId;
    public $questions = [];
    public string $fontColor = '#000000';
    public string $font = 'Arial';
    public string $buttonColor = '#007bff';
    public $removedOptions = [];

    protected $listeners = [
        'surveyUpdated' => 'updateSurveyStyles',
        'question-added' => 'addQuestion',
        'questionDropped' => 'handleQuestionDrop',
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
                'survey_page_id' => $question->survey_page_id,
                'page_number' => $question->page_number,
            ];

            if (in_array($question->type, ['mcq', 'radio'])) {
                $q['options'] = $question->options->map(function ($option) {
                    return [
                        'id' => $option->id,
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
                $q['rows'] = $question->options
                    ->where('option_type', 'matrix_row')
                    ->map(fn($opt) => [
                        'id'   => $opt->id,
                        'text' => $opt->option,
                    ])
                    ->values()
                    ->toArray();

                $q['columns'] = $question->options
                    ->where('option_type', 'matrix_column')
                    ->map(fn($opt) => [
                        'id'   => $opt->id,
                        'text' => $opt->option,
                    ])
                    ->values()
                    ->toArray();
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

    // Drag and Drop Methods
    public function reorderQuestions($oldIndex, $newIndex)
    {
        $question = array_splice($this->questions, $oldIndex, 1)[0];
        array_splice($this->questions, $newIndex, 0, [$question]);

        $this->js("toastr.info('Question order updated!')");
    }

    public function reorderOptions($questionIndex, $oldIndex, $newIndex)
    {
        $options = $this->questions[$questionIndex]['options'];
        $option = array_splice($options, $oldIndex, 1)[0];
        array_splice($options, $newIndex, 0, [$option]);

        $this->questions[$questionIndex]['options'] = $options;
        $this->js("toastr.info('Option order updated!')");
    }

    public function reorderMatrixRows($questionIndex, $oldIndex, $newIndex)
    {
        $rows = $this->questions[$questionIndex]['rows'];
        $row = array_splice($rows, $oldIndex, 1)[0];
        array_splice($rows, $newIndex, 0, [$row]);

        $this->questions[$questionIndex]['rows'] = $rows;
        $this->js("toastr.info('Matrix row order updated!')");
    }

    public function reorderMatrixColumns($questionIndex, $oldIndex, $newIndex)
    {
        $columns = $this->questions[$questionIndex]['columns'];
        $column = array_splice($columns, $oldIndex, 1)[0];
        array_splice($columns, $newIndex, 0, [$column]);

        $this->questions[$questionIndex]['columns'] = $columns;
        $this->js("toastr.info('Matrix column order updated!')");
    }

    public function updateSurveyStyles($data)
    {
        $this->font = $data['font'];
        $this->fontColor = $data['fontColor'];
        $this->buttonColor = $data['buttonColor'];
    }

    public function addQuestion($type, $page)
    {
        $question = [
            'id' => null,
            'type' => $type,
            'question_text' => $this->suggestedQuestions[$type][0] ?? '',
            'survey_page_id' => $page['id'] ?? null,
            'page_number' => $page['page_number'] ?? null,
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
            $question['rows'] = [
                ['id' => null, 'text' => ''],
                ['id' => null, 'text' => ''],
            ];
            $question['columns'] = [
                ['id' => null, 'text' => ''],
                ['id' => null, 'text' => ''],
            ];
        }

        if ($type === 'datetime') {
            $question['datetime'] = now()->format('Y-m-d\TH:i');
        }

        if ($type === 'nps') {
            $question['rating_scale'] = '1';
        }

        $this->questions[] = $question;
        $this->js("toastr.success('Question added successfully!')");
    }

    // In CreateSurvey.php
    public function handleQuestionDrop(string $type)
    {
        if (!$type) return;

        $page = [
            'id' => $this->pages[0]['id'] ?? null,
            'page_number' => $this->pages[0]['page_number'] ?? 1,
        ];

        $this->addQuestion($type, $page);
    }


    public function removeQuestion($index, $questionId = null)
    {
        if ($questionId) {
            $question = Question::with('options')->find($questionId);
            if ($question) {
                SurveyQuestionLogic::where('question_id', $questionId)
                    ->orWhere('next_question_id', $questionId)
                    ->delete();

                $question->options()->delete();
                $survey = Survey::with('questions.options')->findOrFail($this->surveyId);
                if ($survey && $survey->is_multilingual == 1) {
                    SurveyQuestionsLanguage::where('question_id', $questionId)
                        ->where('survey_id', $this->surveyId)
                        ->delete();
                }
                $question->delete();

                $this->js("toastr.error('Question, its logic, options, and translations have been deleted successfully.')");
            }
        }

        unset($this->questions[$index]);
        $this->questions = array_values($this->questions);
    }

    public function addOption($questionIndex)
    {
        $this->questions[$questionIndex]['options'][] = ['id' => '', 'text' => '', 'image' => null];
        $this->js("toastr.success('Option added successfully!')");
    }

    public function removeOption($questionIndex, $optionIndex)
    {
        $removedOption = $this->questions[$questionIndex]['options'][$optionIndex] ?? null;

        if (!empty($removedOption['id'])) {
            $option = Option::find($removedOption['id']);
            if ($option) {
                if ($option->image && Storage::disk('public')->exists($option->image)) {
                    Storage::disk('public')->delete($option->image);
                }
                $option->delete();
            }
        }

        unset($this->questions[$questionIndex]['options'][$optionIndex]);
        $this->questions[$questionIndex]['options'] = array_values($this->questions[$questionIndex]['options']);
        $this->js("toastr.info('Option removed successfully!')");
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
        $this->questions[$index]['rows'][] = [
            'id' => null,
            'text' => '',
        ];
        $this->js("toastr.success('Matrix row added successfully!')");
    }

    public function removeMatrixRow($index, $rowIndex)
    {
        $row = $this->questions[$index]['rows'][$rowIndex];
        if (!empty($row['id'])) {
            Option::where('id', $row['id'])->delete();
            $this->js("toastr.info('Matrix row deleted successfully.')");
        }
        unset($this->questions[$index]['rows'][$rowIndex]);
        $this->questions[$index]['rows'] = array_values($this->questions[$index]['rows']);
    }

    public function addMatrixColumn($index)
    {
        $this->questions[$index]['columns'][] = [
            'id' => null,
            'text' => '',
        ];
        $this->js("toastr.success('Matrix column added successfully!')");
    }

    public function removeMatrixColumn($index, $colIndex)
    {
        $column = $this->questions[$index]['columns'][$colIndex];
        if (!empty($column['id'])) {
            Option::where('id', $column['id'])->delete();
            $this->js("toastr.info('Matrix column deleted successfully.')");
        }
        unset($this->questions[$index]['columns'][$colIndex]);
        $this->questions[$index]['columns'] = array_values($this->questions[$index]['columns']);
    }

    public function saveSurvey()
    {
        $this->validate([
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string|min:3',
            'questions.*.type' => 'required|in:text,input,file,datetime,nps,mcq,radio,rating,matrix',
            'questions.*.options' => 'required_if:questions.*.type,mcq,radio|array|min:2',
            'questions.*.options.*.text' => 'required_if:questions.*.type,mcq,radio|string|min:1',
            'questions.*.rows' => 'required_if:questions.*.type,matrix|array|min:1',
            'questions.*.rows.*.text' => 'required_if:questions.*.type,matrix|string|min:1',
            'questions.*.columns' => 'required_if:questions.*.type,matrix|array|min:1',
            'questions.*.columns.*.text' => 'required_if:questions.*.type,matrix|string|min:1',
        ], [
            'questions.required' => 'At least one question is required.',
            'questions.*.question_text.required' => 'Question text is required.',
            'questions.*.question_text.min' => 'Question text must be at least 3 characters.',
            'questions.*.options.required_if' => 'Options are required for MCQ/Radio questions.',
            'questions.*.options.min' => 'At least two options are required for MCQ/Radio questions.',
            'questions.*.options.*.text.required_if' => 'Option text is required.',
            'questions.*.rows.required_if' => 'At least one row is required for matrix questions.',
            'questions.*.columns.required_if' => 'At least one column is required for matrix questions.',
            'questions.*.rows.*.text.required_if' => 'Row text is required.',
            'questions.*.columns.*.text.required_if' => 'Column text is required.',
        ]);

        DB::beginTransaction();

        try {
            foreach ($this->questions as $sort_order => $q) {
                $question = Question::updateOrCreate(
                    ['id' => $q['id'] ?? null],
                    [
                        'survey_id' => $this->surveyId,
                        'type' => $q['type'],
                        'sort_order' => $sort_order + 1, // Update sort order based on drag & drop
                        'question' => $q['question_text'],
                        'scale' => $q['rating_scale'] ?? null,
                        'design' => $q['rating_design'] ?? null,
                        'slug' => $q['slug'] ?? Str::uuid(),
                        'survey_page_id' => $q['survey_page_id'] ?? null,
                        'page_number'    => $q['page_number'] ?? null,
                    ]
                );

                // Handle MCQ/Radio options
                if (in_array($q['type'], ['mcq', 'radio'])) {
                    foreach ($q['options'] as $optionIndex => $option) {
                        $existingImage = !empty($option['id']) ? Option::where('id', $option['id'])->value('image') : null;

                        $data = [
                            'question_id' => $question->id,
                            'option'      => $option['text'] ?? '',
                            'option_type' => $q['type'] ?? '',
                            'image'       => $existingImage,
                            'sort_order'  => $optionIndex, // Maintain drag & drop order
                        ];

                        if (isset($option['image']) && is_object($option['image'])) {
                            $data['image'] = $option['image']->store('survey-options', 'public');
                        }

                        Option::updateOrCreate(
                            ['id' => !empty($option['id']) ? $option['id'] : null],
                            $data
                        );
                    }
                }

                // Handle Matrix Question
                if ($q['type'] === 'matrix') {
                    foreach ($q['rows'] as $rowIndex => $row) {
                        $rowText = is_array($row) ? $row['text'] : $row;
                        $rowId = is_array($row) ? $row['id'] ?? null : null;

                        Option::updateOrCreate(
                            ['id' => $rowId],
                            [
                                'question_id' => $question->id,
                                'option'      => $rowText,
                                'option_type' => 'matrix_row',
                                'image'       => null,
                                'sort_order'  => $rowIndex, // Maintain drag & drop order
                            ]
                        );
                    }

                    foreach ($q['columns'] as $colIndex => $col) {
                        $colText = is_array($col) ? $col['text'] : $col;
                        $colId = is_array($col) ? $col['id'] ?? null : null;

                        Option::updateOrCreate(
                            ['id' => $colId],
                            [
                                'question_id' => $question->id,
                                'option'      => $colText,
                                'option_type' => 'matrix_column',
                                'image'       => null,
                                'sort_order'  => $colIndex, // Maintain drag & drop order
                            ]
                        );
                    }
                }
            }

            Survey::where('id', $this->surveyId)->update([
                'font' => $this->font,
                'text_color' => $this->fontColor,
                'button_color' => $this->buttonColor,
            ]);

            DB::commit();
            $this->js("toastr.success('Survey questions saved successfully!')");
            return redirect()->route('survey-add-logic', base64_encode($this->surveyId));
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            $this->js("toastr.error('Something went wrong while saving. Please try again.')");
        }
    }

    public function render()
    {
        return view('livewire.survey.create-survey', ['questions' => $this->questions]);
    }
}
