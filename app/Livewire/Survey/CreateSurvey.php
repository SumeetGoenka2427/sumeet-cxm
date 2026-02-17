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
use Livewire\Attributes\On;

class CreateSurvey extends Component
{
    use WithFileUploads;
    public $selectedRating = 1;
    public $selectedScore;
    public $surveyId;
    public $survey;
    public $surveyName;
    public $editing = false;
    public $togglePreview = false;
    public $questions = [];
    public string $fontColor = '#000000';
    public string $font = 'Arial';
    public string $buttonColor = '#007bff';
    public $dateTimeType = 'datetime';
    public $timeFormat = '24';
    public $removedOptions = [];

    protected $listeners = [
        'surveyUpdated' => 'updateSurveyStyles',
        'question-added' => 'addQuestion',
        'questionDropped' => 'handleQuestionDrop',
        'questionsReordered' => 'updateGroupOrder',
        'refresh' => '$refresh',

    ];

    public $suggestedQuestions = [
        'nps' => ['How likely are you to recommend our company to a friend or colleague?'],
        'mcq' => ['Which of the following services have you used from us?'],
        'radio' => ['How satisfied are you with the quality of our products?'],
        'rating' => ['Please rate your overall experience with our service.'],
        'matrix' => ['Please evaluate the following aspects of our service.'],
        'input' => ['What is your full name?'],
        'file' => ['Please upload any supporting documents (if applicable).'],
        'text' => ['Please share your detailed feedback or suggestions.'],
        'datetime' => ['When would you prefer to schedule your appointment?'],
        'csat' => ['How satisfied are you with your recent interaction or purchase?'],
        'ces' => ['How easy was it to get your issue resolved with us today?'],
    ];

    public function selectRating($value)
    {
        $this->selectedRating = (int) $value;
    }

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;


        $this->loadQuestions();
    }
    public function saveName()
    {
        Survey::where('id', $this->surveyId)->update([
            'name' => $this->surveyName
        ]);

        $this->editing = false;
    }
    public function loadQuestions()
    {
        $this->survey = Survey::withoutGlobalScope('excludeTemplates')->with('questions.options')->findOrFail($this->surveyId);
        $this->surveyName = $this->survey->name;
        $this->font =  $this->survey->font ?? 'Arial';
        $this->fontColor =  $this->survey->text_color ?? '#000000';
        $this->buttonColor =  $this->survey->button_color ?? '#007bff';
        $this->questions =  $this->survey->questions()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($question) {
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

                if ($question->type === 'csat') {
                    $q['rating_scale'] = $question->scale ?? 5;
                    $q['rating_design'] = $question->design ?? 'stars';
                    $q['reverse_order'] = $question->reverse_order ?? false;
                    $q['score'] = 1;
                }

                if ($question->type === 'ces') {
                    $q['rating_scale'] = $question->scale ?? 7;
                    $q['rating_design'] = $question->design ?? 'buttons';
                    $q['reverse_order'] = $question->reverse_order ?? false;
                    $q['score'] = 1;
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
    #[On('add-question')]
    public function addQuestionFromSidebar($type, $index = 0)
    {
        $this->addQuestion($type, null, $index);
    }

    public function updateSurveyStyles($data)
    {
        $this->font = $data['font'];
        $this->fontColor = $data['fontColor'];
        $this->buttonColor = $data['buttonColor'];
    }

    public function reorderQuestions($oldIndex, $newIndex)
    {
        $question = array_splice($this->questions, $oldIndex, 1)[0];
        array_splice($this->questions, $newIndex, 0, [$question]);
        $this->js("toastr.info('Question order updated!')");
    }

    public function addQuestion($type, $page = null, $index)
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

        if ($type === 'csat') {
            $question['rating_scale'] = 5;
            $question['rating_design'] = 'emoji';
            $question['score'] = 1;
        }

        if ($type === 'ces') {
            $question['rating_scale'] = 7;
            $question['rating_design'] = 'buttons';
            $question['score'] = 1;
        }

        array_splice($this->questions, $index + 1, 0, [$question]);
    }

    public function handleQuestionDrop(string $type)
    {

        if (!$type) return;

        $page = [
            'id' => $this->pages[0]['id'] ?? null,
            'page_number' => $this->pages[0]['page_number'] ?? 1,
        ];
        $this->addQuestion($type, $page, null);
    }


    public function updateGroupOrder($order)
    {
        foreach ($order as $sort => $id) {
            Question::where('id', $id)->update([
                'sort_order' => $sort + 1
            ]);
        }

        $this->loadQuestions();
    }


    public function updateTaskOrder($orderedIds)
    {
        // foreach ($orderedIds as $index => $id) {
        //     QuestionOption::where('id', $id)->update([
        //         'sort_order' => $index + 1
        //     ]);
        // }

        // $this->loadQuestions();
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
                $survey = Survey::withoutGlobalScope('excludeTemplates')->with('questions.options')->findOrFail($this->surveyId);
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
    }

    public function addOption($questionIndex)
    {
        $this->questions[$questionIndex]['options'][] = ['id' => '', 'text' => '', 'image' => null];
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
    }

    public function updateRatingSettings($index, $field, $value)
    {
        if (!isset($this->questions[$index])) return;

        switch ($field) {
            case 'scale':
                $this->questions[$index]['rating_scale'] = $value;
                break;
            case 'design':
                $this->questions[$index]['rating_design'] = $value;
                break;
        }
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
    public function setRating($score, $index)
    {
        $this->questions[$index]['score'] = $score;
    }
    public function updateNPSReverseRating($index, $value)
    {

        // dd($index, $value);
        $this->questions[$index]['rating_design'] = (bool) $value;
        $this->dispatch('updateNPSReverseRating', index: $index, value: (bool) $value);
    }

    public function addMatrixRow($index)
    {
        $this->questions[$index]['rows'][] = [
            'id' => null,
            'text' => '',
        ];
    }

    public function addMatrixColumn($index)
    {
        $this->questions[$index]['columns'][] = [
            'id' => null,
            'text' => '',
        ];
    }

    public function removeMatrixRow($index, $rowIndex)
    {
        if (!isset($this->questions[$index]['rows'][$rowIndex])) {
            $this->js("toastr.warning('No row found to remove.')");
            return;
        }

        $row = $this->questions[$index]['rows'][$rowIndex];

        if (!empty($row['id'])) {
            Option::where('id', $row['id'])->delete();
            $this->js("toastr.info('Matrix row deleted successfully.')");
        }

        unset($this->questions[$index]['rows'][$rowIndex]);
        $this->questions[$index]['rows'] = array_values($this->questions[$index]['rows']);

        if (count($this->questions[$index]['rows']) < 1) {
            $this->questions[$index]['rows'][] = ['id' => null, 'text' => ''];
        }
    }

    public function removeMatrixColumn($index, $colIndex)
    {
        if (!isset($this->questions[$index]['columns'][$colIndex])) {
            $this->js("toastr.warning('No column found to remove.')");
            return;
        }

        $column = $this->questions[$index]['columns'][$colIndex];

        if (!empty($column['id'])) {
            Option::where('id', $column['id'])->delete();
            $this->js("toastr.info('Matrix column deleted successfully.')");
        }

        unset($this->questions[$index]['columns'][$colIndex]);
        $this->questions[$index]['columns'] = array_values($this->questions[$index]['columns']);

        if (count($this->questions[$index]['columns']) < 1) {
            $this->questions[$index]['columns'][] = ['id' => null, 'text' => ''];
        }
    }

    public function removeLastMatrixRow($index)
    {
        $lastRowIndex = count($this->questions[$index]['rows']) - 1;

        if ($lastRowIndex < 0) {
            $this->js("toastr.warning('No rows to remove')");
            return;
        }

        $this->removeMatrixRow($index, $lastRowIndex);
    }

    public function removeLastMatrixColumn($index)
    {
        $lastColIndex = count($this->questions[$index]['columns']) - 1;

        if ($lastColIndex < 0) {
            $this->js("toastr.warning('No columns to remove')");
            return;
        }

        $this->removeMatrixColumn($index, $lastColIndex);
    }

    public function previewSurvey()
    {
        $this->togglePreview = true;
        $this->saveSurvey();
    }

    public function backToEdit()
    {
        $this->togglePreview = false;
    }

    public function saveSurvey()
    {
        try {
            $this->validate([
                'questions' => 'required|array|min:1',
                'questions.*.question_text' => 'required|string|min:3',
                'questions.*.type' => 'required|in:text,input,file,datetime,nps,mcq,radio,rating,matrix,csat,ces',
                'questions.*.options' => 'required_if:questions.*.type,mcq,radio|array|min:2',
                'questions.*.options.*.text' => 'required_if:questions.*.type,mcq,radio|string|min:1',
                // 'questions.*.options.*.image' => 'nullable|image|max:2048',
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
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->togglePreview = false;
            foreach ($e->validator->errors()->all() as $error) {
                $this->js("toastr.error('{$error}')");
            }
            return;
        }
        DB::beginTransaction();

        try {
            $sort_order = 0;

            foreach ($this->questions as $q) {
                $sort_order++;

                $question = Question::firstOrNew([
                    'id' => $q['id'] ?? null,
                ]);

                // Set slug ONLY if creating
                if (!$question->exists) {
                    $question->slug = $q['slug'] ?? Str::uuid();
                }

                $question->survey_id      = $this->surveyId;
                $question->type           = $q['type'];
                $question->sort_order     = $sort_order;
                $question->question       = $q['question_text'];
                $question->scale          = $q['rating_scale'] ?? null;
                $question->design         = $q['rating_design'] ?? null;
                $question->survey_page_id = $q['survey_page_id'] ?? null;
                $question->page_number    = $q['page_number'] ?? null;

                $question->save();

                // Handle MCQ/Radio options
                if (in_array($q['type'], ['mcq', 'radio'])) {
                    foreach ($q['options'] as $option) {
                        $existingImage = !empty($option['id']) ? Option::where('id', $option['id'])->value('image') : null;

                        $data = [
                            'question_id' => $question->id,
                            'option'      => $option['text'] ?? '',
                            'option_type' => $q['type'] ?? '',
                            'image'       => $existingImage,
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
                    foreach ($q['rows'] as $row) {
                        $rowText = is_array($row) ? $row['text'] : $row;
                        $rowId = is_array($row) ? $row['id'] ?? null : null;

                        Option::updateOrCreate(
                            ['id' => $rowId],
                            [
                                'question_id' => $question->id,
                                'option'      => $rowText,
                                'option_type' => 'matrix_row',
                                'image'       => null,
                            ]
                        );
                    }

                    foreach ($q['columns'] as $col) {
                        $colText = is_array($col) ? $col['text'] : $col;
                        $colId = is_array($col) ? $col['id'] ?? null : null;

                        Option::updateOrCreate(
                            ['id' => $colId],
                            [
                                'question_id' => $question->id,
                                'option'      => $colText,
                                'option_type' => 'matrix_column',
                                'image'       => null,
                            ]
                        );
                    }
                }
            }

            // Survey::withoutGlobalScope('excludeTemplates')->where('id', $this->surveyId)->update([
            //     'font' => $this->font,
            //     'text_color' => $this->fontColor,
            //     'button_color' => $this->buttonColor,
            // ]);

            DB::commit();
            if ($this->togglePreview == false) {
                $this->js("toastr.success('Survey questions saved successfully!')");
                return redirect()->route('survey-add-logic', base64_encode($this->surveyId));
            } else {
                $this->togglePreview = true;
                $this->js("toastr.success('Previewing Loading...')");
                $this->dispatch('openSurveyPreviewModal');
            }
            // return redirect()->route('survey-preview', base64_encode($this->surveyId));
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
