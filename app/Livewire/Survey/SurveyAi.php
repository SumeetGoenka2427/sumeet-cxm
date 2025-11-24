<?php

namespace App\Livewire\Survey;

use App\Models\Option;
use App\Models\Question;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class SurveyAi extends Component
{
    public $surveyId;
    public $questions;
    public $typeOfSurvey;
    public $chatOn = false;
    public $isTyping = false;

    public $steps = [];
    public $currentStep = 0;
    public $chatMessages = [];
    public $surveyTemplates = [];
    public $userTypedInput = '';
    public $finalAnswers = [];
    public $directChat = false;

    public $url;
    public $questionsData = [];

    public $staticInput = [
        [
            'title' => 'Employee Feedback',
            'icon'  => 'employee-feedback.svg',
            'desc'  => 'Employee experience and work culture insights.'
        ],
        [
            'title' => 'Customer Satisfaction',
            'icon'  => 'customer-satisfaction.svg',
            'desc'  => 'Understand customer satisfaction and service quality.'
        ],
        [
            'title' => 'Website Feedback',
            'icon'  => 'website-feedback.svg',
            'desc'  => 'Collect feedback on UI/UX and website performance.'
        ],
        [
            'title' => 'Product Experience',
            'icon'  => 'product-experience.svg',
            'desc'  => 'Learn how customers experience your product.'
        ],
    ];

    public function mount()
    {
        $this->url = "https://surveyai.qdegrees.com";
    }

    public function genrateQuestionFlow($surveyType)
    {
        try {
            $this->typeOfSurvey = $surveyType;
            $this->chatOn = true;
            $this->directChat = false;
            $this->finalAnswers = [];
            $this->surveyTemplates = [];
            $this->chatMessages = [];
            $this->steps = [];
            $this->currentStep = 0;

            $response = Http::post($this->url . '/generate_question_flow', [
                'user_input' => $surveyType
            ]);

            if ($response->failed()) {
                $this->js("toastr.error('API request failed')");
                return;
            }

            $data = $response->json();
            $this->steps = $data['question_flow'] ?? [];

            if (empty($this->steps)) {
                $this->js("toastr.error('No clarifying questions received')");
                return;
            }

            $this->addAiMessage($this->steps[0]);
        } catch (\Exception $e) {
            $this->js("toastr.error('Something went wrong')");
        }
    }

    public function addAiMessage($step)
    {
        $this->chatMessages[] = [
            'type' => 'ai',
            'question' => $step['q'],
            'options' => $step['options'] ?? []
        ];
    }

    public function addUserMessage($answer)
    {
        $this->chatMessages[] = [
            'type' => 'user',
            'answer' => $answer
        ];
    }

    public function answerOption($option)
    {
        $this->finalAnswers[] = $option;
        $this->addUserMessage($option);
        $this->currentStep++;

        if (isset($this->steps[$this->currentStep])) {
            $this->addAiMessage($this->steps[$this->currentStep]);
            return;
        }

        $this->generateSurvey();
    }
    #[On('runDirectSurvey')]
    public function runDirectSurvey($input)
    {
        $this->generateSurveyDirect($input);
    }

    public function processUserTyped()
    {
        // DIRECT CHAT (no suggestion clicked)
        if (!$this->chatOn) {

            $this->directChat = true;

            $this->typeOfSurvey = $this->userTypedInput;

            // Add user message instantly
            $this->chatMessages[] = [
                'type' => 'user',
                'answer' => $this->userTypedInput
            ];

            $input = $this->userTypedInput;
            $this->userTypedInput = '';

            $this->isTyping = true;

            // CALL NEXT CYCLE
            $this->dispatch('runDirectSurvey', input: $input);

            return;
        }


        // NORMAL CLARIFICATION FLOW
        if (trim($this->userTypedInput) === '') {
            $this->js("toastr.warning('Please type something')");
            return;
        }

        $this->chatMessages[] = [
            'type' => 'user',
            'answer' => $this->userTypedInput
        ];

        $this->finalAnswers[] = $this->userTypedInput;
        $this->userTypedInput = '';

        $this->isTyping = true; // Start loader


        // Last clarifying answer → generate survey
        if (count($this->finalAnswers) >= count($this->steps)) {
            $this->generateSurvey();
            return;
        }

        // Otherwise ask next question
        $this->sendNextAIQuestion();
    }

    public function generateSurvey()
    {
        try {

            $inputString = implode(', ', $this->finalAnswers);

            $response = Http::post($this->url . '/generate_survey', [
                'user_input' => $inputString
            ]);

            $this->isTyping = false; // Stop loader

            if ($response->failed()) {
                $this->js("toastr.error('Survey template API failed')");
                return;
            }

            $this->surveyTemplates = $response->json()['surveys'] ?? [];

            $this->chatMessages[] = [
                'type' => 'ai',
                'question' => "📋 Your survey templates are ready!",
                'options' => []
            ];
        } catch (\Exception $e) {
            $this->isTyping = false;
            $this->js("toastr.error('Template generation error')");
        }
    }

    public function generateSurveyDirect($input)
    {
        try {

            $response = Http::post($this->url . '/generate_survey', [
                'user_input' => $input
            ]);

            $this->isTyping = false; // Stop loader

            if ($response->failed()) {
                $this->js("toastr.error('Survey generation failed')");
                return;
            }

            $this->surveyTemplates = $response->json()['surveys'] ?? [];

            $this->chatMessages[] = [
                'type' => 'ai',
                'question' => "📋 Here are your survey templates!",
                'options' => []
            ];
        } catch (\Exception $e) {
            $this->isTyping = false;
            $this->js("toastr.error('Survey generation error')");
        }
    }


    public function generateMore($index)
    {
        $lastUser = collect($this->chatMessages)
            ->where('type', 'user')
            ->last();

        $input = $lastUser['answer'] ?? $this->typeOfSurvey ?? 'survey';

        if ($this->directChat) {
            $this->generateSurveyDirect($input);
        } else {
            $this->generateSurvey();
        }
    }

    public function selectTemplate($index)
    {
        if (!isset($this->surveyTemplates[$index])) {
            $this->js("toastr.error('Invalid template selected')");
            return;
        }

        $template = $this->surveyTemplates[$index];
        $this->questionsData = ['surveys' => [$template]];
        $this->questions = [];

        foreach ($template['questions'] as $q) {
            $this->questions[] = [
                'question_text' => $q['question'],
                'type' => $q['scale_type'],
                'options' => [],
                'rows' => [],
                'columns' => [],
            ];
        }

        $this->saveSurvey();
    }

    public function saveSurvey()
    {
        try {
            $surveyTitle = $this->questionsData['surveys'][0]['title'] ?? 'Untitled Survey';

            $survey = Survey::create([
                'name'      => $surveyTitle,
                'client_id' => Auth::id(),
            ]);

            $this->surveyId = $survey->id;
        } catch (\Exception $e) {
            $this->js("toastr.error('Failed to create survey.')");
            return;
        }

        DB::beginTransaction();

        try {
            $sort_order = 0;

            foreach ($this->questions as $q) {
                $sort_order++;

                $scale = null;
                $design = null;

                if (in_array($q['type'], ['nps', 'rating', 'csat', 'ces'])) {
                    $scale = $q['type'] === 'nps' ? 10 : 5;
                    $design = '3';
                }

                $question = Question::create([
                    'survey_id'  => $this->surveyId,
                    'type'       => $q['type'],
                    'sort_order' => $sort_order,
                    'question'   => $q['question_text'],
                    'scale'      => $scale,
                    'design'     => $design,
                    'slug'       => Str::uuid(),
                ]);

                if (in_array($q['type'], ['mcq', 'radio'])) {
                    foreach ($q['options'] as $option) {
                        Option::create([
                            'question_id' => $question->id,
                            'option'      => $option['text'] ?? '',
                            'option_type' => $q['type'],
                            'image'       => null,
                        ]);
                    }
                }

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

            DB::commit();

            $this->js("toastr.success('Survey saved successfully!')");
            return redirect()->route('survey-add-logic', base64_encode($this->surveyId));
        } catch (\Exception $e) {
            DB::rollBack();
            $this->js("toastr.error('Something went wrong while saving. Please try again.')");
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-ai');
    }
}
