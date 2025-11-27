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
    public $isTemplateMore = true;

    public $steps = [];
    public $currentStep = 0;
    public $chatMessages = [];
    public $surveyTemplates = [];
    public $userTypedInput = null;
    public $finalAnswers = [];
    public $selectTemplatePreview = '';
    public $selectedTemplate = null;
    public $chatFlag = '';
    public $focusArea = '';
    public $directChat = [];
    public $activeIndex = null;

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
    public function togglePreview()
    {
        $this->selectTemplatePreview = "";
    }

    public function genrateQuestionFlow($surveyType)
    {
        try {
            $this->isTyping = true;
            $this->typeOfSurvey = $surveyType;
            $this->chatOn = true;
            $this->finalAnswers = [];
            $this->surveyTemplates = [];
            $this->chatMessages = [];
            $this->steps = [];
            $this->currentStep = 0;
            $this->finalAnswers[] = $surveyType;

            $response = Http::post($this->url . '/generate_question_flow', [
                'user_input' => $surveyType
            ]);

            if ($response->failed()) {
                $this->js("toastr.error('API request failed')");
                return;
            }
            $this->isTyping = false;
            $data = $response->json();

            $this->steps = collect($data['question_flow'] ?? [])
                ->filter(function ($item) {
                    return isset($item['options']);
                })
                ->values()
                ->toArray();

            // dd($this->steps);
            if (empty($this->steps)) {
                $this->js("toastr.error('No clarifying questions received')");
                return;
            }

            $this->addAiMessage($this->steps[0]);
        } catch (\Exception $e) {
            // dd($e->getMessage() . '-' . $e->getLine());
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
        $this->handleUserAnswer($option);
    }

    public function handleUserAnswer($answer)
    {
        try {
            $this->isTyping = true;

            // Save answer
            $this->finalAnswers[] = $answer;
            $this->addUserMessage($answer);

            for ($i = count($this->chatMessages) - 1; $i >= 0; $i--) {
                if ($this->chatMessages[$i]['type'] === 'ai') {
                    $this->chatMessages[$i]['options'] = [];
                    break;
                }
            }

            $this->currentStep++;

            if (isset($this->steps[$this->currentStep])) {
                $this->addAiMessage($this->steps[$this->currentStep]);
                $this->isTyping = false;
                return;
            }
            $this->dispatch('clarificationCompleted');
        } catch (\Exception $th) {
            // dd($th->getMessage() . '-' . $th->getLine());
        }
        // Start loader

    }

    #[On('generateSurveyFromClient')]
    public function generateSurveyFromClient()
    {
        $this->isTyping = true;
        $this->generateSurvey();
    }


    #[On('processUserTypedJs')]
    public function processUserTyped($input)
    {
        $this->isTemplateMore = false;
        $this->directChat[] = $input;
        if ($this->activeIndex !== null) {
            $this->generateMore($input);
            $this->activeIndex = null;
            return;
        }

        if (!trim($input)) {
            $this->js("toastr.warning('Please type something')");
            return;
        }

        if (!$this->chatOn) {
            $this->genrateQuestionFlow($input);
            return;
        }
        $this->handleUserAnswer($input);
    }

    public function generateSurvey()
    {
        try {
            $finalString = '';

            foreach ($this->steps as $i => $step) {
                if (!isset($step['q'])) continue;

                $question = $step['q'];
                $answer = $this->finalAnswers[$i + 1] ?? null;

                if ($answer) {
                    $finalString .= "{$question} → {$answer}, ";
                }
            }

            $inputString = $finalString;

            if ($this->chatFlag == 'Please type in focus area for explanation of your survey details and press Enter') {
                // Generate More API
                $response = Http::post($this->url . '/generate_more_surveys', [
                    'survey_type' => $this->typeOfSurvey,
                    'focus_area'  => $this->focusArea
                ]);

                $new = $response->json()['templates'] ?? [];

                // Append templates
                $this->surveyTemplates = array_merge($this->surveyTemplates, $new);
                $this->chatFlag = '';
            } else {
                // Normal Survey Generate API
                $response = Http::post($this->url . '/generate_survey', [
                    'user_input' => $inputString,
                ]);

                $new = $response->json()['surveys'] ?? [];
                $this->surveyTemplates = $new;
            }

            $this->isTyping = false;
            $this->isTemplateMore = true;

            $this->chatMessages[] = [
                'type' => 'ai',
                'question' => "Your survey templates are ready!",
                'options' => []
            ];
        } catch (\Exception $e) {
            $this->isTyping = false;
            $this->js("toastr.error('Template generation error')");
        }
    }

    public function generateMoreLoad()
    {
        $this->activeIndex = '2';
        $this->chatFlag = 'Please type in focus area for explanation of your survey details and press Enter';
    }
    public function generateMore($input)
    {
        $this->chatFlag = 'Please type in focus area for explanation of your survey details and press Enter';
        $this->isTemplateMore = false;
        $this->focusArea = $input;
        $this->chatMessages[] = [
            'type' => 'user',
            'answer' => $input
        ];

        $this->isTyping = true;

        $this->dispatch('generateMoreQueued');
    }

    #[On('generateMoreQueued')]
    public function runGenerateMore()
    {
        $this->generateSurvey();
        $this->isTemplateMore = true;
    }
    public function mapScaleTypeToQuestionType($scale)
    {
        return match (strtolower($scale)) {
            'nps' => '10',
            'ces' => '5',
            'csat' => '5',
            'rating' => '5',
            default => 'text',
        };
    }
    public function mapDesgineToQuestionType($scale)
    {
        return match (strtolower($scale)) {
            'nps' => '0',
            'ces' => 'emoji',
            'csat' => 'emoji',
            'rating' => 'star',
            default => 'text',
        };
    }


    public function finalizeTemplate()
    {
        if (!$this->selectedTemplate) {
            $this->js("toastr.error('No template selected')");
            return;
        }
        // dd($this->selectedTemplate);
        $this->questions = [];

        foreach ($this->selectedTemplate['questions'] as $q) {
            $this->questions[] = [
                'question_text' => $q['question'],
                'type' => $q['scale_type'],
                'scale' => $this->mapScaleTypeToQuestionType($q['scale_type']),
                'design' => $this->mapDesgineToQuestionType($q['scale_type']),
                'options' => isset($q['option']) ? $q['option'] : null,
                'rows' => [],
                'columns' => []
            ];
        }
        // dd($this->questions);
        $this->saveSurvey();
    }

    public function selectTemplate($index)
    {
        $this->selectTemplatePreview = 'previewShow';

        if (!isset($this->surveyTemplates[$index])) {
            $this->js("toastr.error('Invalid template selected')");
            return;
        }

        $this->selectedTemplate = $this->surveyTemplates[$index];
    }


    public function saveSurvey()
    {
        try {
            $surveyTitle = $this->selectedTemplate['title'] ?? 'Untitled Survey';

            $survey = Survey::create([
                'name'        => $surveyTitle,
                'client_id'   => Auth::id(),
                'is_template' => 'Ai',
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

                $question = Question::create([
                    'survey_id'  => $this->surveyId,
                    'type'       => $q['type'],
                    'sort_order' => $sort_order,
                    'question'   => $q['question_text'],
                    'scale'      => $q['scale'],     // ← use scale from finalizeTemplate()
                    'design'     => $q['design'],    // ← use design from finalizeTemplate()
                    'slug'       => Str::uuid(),
                ]);

                if (!empty($q['options']) && is_array($q['options'])) {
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
                        Option::create([
                            'question_id' => $question->id,
                            'option'      => is_array($row) ? $row['text'] : $row,
                            'option_type' => 'matrix_row',
                            'image'       => null,
                        ]);
                    }

                    foreach ($q['columns'] as $col) {
                        Option::create([
                            'question_id' => $question->id,
                            'option'      => is_array($col) ? $col['text'] : $col,
                            'option_type' => 'matrix_column',
                            'image'       => null,
                        ]);
                    }
                }
            }

            DB::commit();

            $this->js("toastr.success('Survey saved successfully!')");
            return redirect()->route('create-survey', base64_encode($this->surveyId));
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
