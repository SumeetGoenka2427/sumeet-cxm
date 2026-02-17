<?php

namespace App\Livewire\Survey;

use App\Models\Option;
use App\Models\Question;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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
    public $directChat = [];
    public $finalAnswers = [];
    public $activeIndex = null;
    public $chatFlag = '';
    public $focusArea = '';

    public $selectedTemplate = null;

    public $url;
    public $purpose;

    public function mount()
    {
        // $this->url = "http://192.168.15.52:5000";
        $this->url = "https://surveyai.qdegrees.com";
        $cached = Cache::get($this->getCacheKey());

        if ($cached) {
            $this->steps            = $cached['steps'] ?? [];
            $this->chatMessages     = $cached['chatMessages'] ?? [];
            $this->finalAnswers     = $cached['finalAnswers'] ?? [];
            $this->directChat       = $cached['directChat'] ?? [];
            $this->currentStep      = $cached['currentStep'] ?? 0;
            $this->selectedTemplate = $cached['selectedTemplate'] ?? null;
            $this->chatOn           = $cached['chatOn'] ?? false;
            $this->typeOfSurvey     = $cached['typeOfSurvey'] ?? null;
            $this->activeIndex      = $cached['activeIndex'] ?? null;
            $this->chatFlag         = $cached['chatFlag'] ?? '';
            $this->focusArea        = $cached['focusArea'] ?? '';
        }
        if (request()->get('reset')) {
            $this->resetChat();
        }
    }
    public function parsedInputs()
    {
        $data = [
            'user_input' => trim(implode(' ', $this->directChat)),
            'audience' => '',
            'purpose' => '',
            'touchpoint' => '',
            'survey_type' => ''
        ];

        foreach ($this->steps as $index => $step) {
            $key = $step['id'];           // "audience", "purpose", "touchpoint", "survey_type"
            $value = $this->finalAnswers[$index + 1] ?? '';

            if ($key) {
                $data[$key] = $value;
            }
        }

        return $data;
    }

    #[On('resetSurveyAiChat')]
    public function resetChat()
    {
        Cache::forget($this->getCacheKey());

        $this->reset([
            'steps',
            'chatMessages',
            'finalAnswers',
            'directChat',
            'currentStep',
            'selectedTemplate',
            'chatOn',
            'typeOfSurvey',
            'activeIndex',
            'chatFlag',
            'focusArea',
            'purpose',
            'isTyping',
            'isTemplateMore',
        ]);
    }

    public function genrateQuestionFlow($surveyType)
    {
        // instant UI updates
        $this->isTyping = true;
        $this->typeOfSurvey = $surveyType;
        $this->chatOn = true;

        $this->finalAnswers = [];
        $this->chatMessages = [];
        $this->steps = [];
        $this->currentStep = 0;
        $this->finalAnswers[] = $surveyType;

        // defer the API call
        $this->dispatch('fetchFlowFromApi', surveyType: $surveyType);
        $this->persistState();
    }
    #[On('fetchFlowFromApi')]
    public function fetchFlowFromApi($surveyType)
    {
        try {
            $inputs = $this->parsedInputs();

            $response = Http::post($this->url . '/generate_question_flow', [
                'user_input'   => $inputs['user_input'],
                'survey_type'  => $inputs['survey_type'],
                'audience'     => $inputs['audience'],
                'purpose'      => $inputs['purpose'],
                'touchpoint'   => $inputs['touchpoint']
            ]);

            $data = $response->json();
            $this->steps = collect($data['question_flow'] ?? [])
                ->filter(fn($item) => isset($item['options']))
                ->values()
                ->toArray();
            // dd($this->steps);
            // loader off
            $this->isTyping = false;

            if (!empty($this->steps)) {
                $this->addAiMessage($this->steps[0]);
            }
        } catch (\Exception $e) {
            $this->isTyping = false;
        }
    }
    protected function getCacheKey()
    {
        $userId = Auth::id() ?? 'guest';
        return "survey_ai_state:{$userId}:{$this->surveyId}";
    }

    protected function persistState()
    {
        $state = [
            'steps'            => $this->steps,
            'chatMessages'     => $this->chatMessages,
            'finalAnswers'     => $this->finalAnswers,
            'directChat'       => $this->directChat,
            'currentStep'      => $this->currentStep,
            'selectedTemplate' => $this->selectedTemplate,
            'chatOn'           => $this->chatOn,
            'typeOfSurvey'     => $this->typeOfSurvey,
            'activeIndex'      => $this->activeIndex,
            'chatFlag'         => $this->chatFlag,
            'focusArea'        => $this->focusArea,
        ];

        Cache::put(
            $this->getCacheKey(),
            $state,
            now()->addMinutes(60) // TTL: auto-expire after 1 hour
        );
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
        $this->persistState();
    }

    public function handleUserAnswer($answer)
    {
        try {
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
                return;
            }
            $this->isTyping = true;

            $this->dispatch('clarificationCompleted');
        } catch (\Exception $th) {
        }
    }

    #[On('generateSurveyFromClient')]
    public function generateSurveyFromClient()
    {
        $this->generateSurvey();
    }

    #[On('processUserTypedJs')]
    public function processUserTyped($input)
    {
        $this->isTemplateMore = false;
        $this->directChat[] = $input;
        $this->isTyping = true;
        $this->dispatch('callGenerateFlow', input: $input);
        $this->persistState();
    }
    #[On('callGenerateFlow')]
    public function callGenerateFlow($input)
    {
        if ($this->activeIndex !== null) {
            $this->generateMore($input);
            return;
        }

        if (!$this->chatOn) {
            $this->genrateQuestionFlow($input);
            return;
        }
        $this->handleUserAnswer($input);
        $this->isTyping = false;
    }


    public function generateSurvey()
    {
        try {
            $finalString = '';

            // foreach ($this->steps as $i => $step) {
            //     if (!isset($step['q'])) continue;
            //     $question = $step['q'];
            //     $answer = $this->finalAnswers[$i + 1] ?? null;
            //     if ($answer) $finalString .= "{$question} → {$answer}, ";
            // }

            // $directChat = implode(',', $this->directChat);
            // $inputString = $directChat . ',' . $finalString;
            if ($this->chatFlag) {
                $inputs = $this->parsedInputs();
                $context = [
                    'detected_audience'     => $inputs['audience'],
                    'detected_purpose'      => $this->purpose ?? $inputs['purpose'],
                    'detected_survey_type'  => $inputs['survey_type'],
                    'detected_touchpoint'   => $inputs['touchpoint'],
                    'original_user_input'   => $inputs['user_input'],
                    'question_flow'         => $this->steps,
                    'skip_questions'        => true
                ];
                // dd($this->focusArea, $context);
                $response = Http::post($this->url . '/generate_more_surveys', [
                    'focus_area' => $this->focusArea,
                    'context' => $context
                ]);


                $new = $response->json()['templates'] ?? [];
                $this->chatFlag = '';
                $this->activeIndex = null;
            } else {
                $inputs = $this->parsedInputs();

                $response = Http::post($this->url . '/generate_survey', [
                    'audience'      => $inputs['audience'],
                    'purpose'       => $inputs['purpose'],
                    'survey_type'   => $inputs['survey_type'],
                    'touchpoint'    => $inputs['touchpoint'],
                    'user_input'    => $inputs['user_input'],
                    'question_flow' => $this->steps,
                    'skip_questions' => true
                ]);


                $new = $response->json()['surveys'] ?? [];
            }

            $this->isTyping = false;
            $this->isTemplateMore = true;

            $this->chatMessages[] = [
                'type' => 'templates',
                'templates' => $new,
                'preview' => 0,
                'selected' => $new[0] ?? null
            ];
            // dd($this->chatMessages);
            $this->selectedTemplate = $new[0] ?? null;
            $this->persistState();
        } catch (\Exception $e) {
            $this->js("toastr.error('Template generation error')");
        }
    }



    public function generateMore($input)
    {
        $this->focusArea = $input;
        $this->chatMessages[] = [
            'type' => 'user',
            'answer' => $input
        ];

        $this->dispatch('generateMoreQueued');
        $this->persistState();
    }

    #[On('generateMoreQueued')]
    public function runGenerateMore()
    {
        $this->generateSurvey();
    }
    public function generateMoreLoad($msgIndex)
    {
        $selected = $this->chatMessages[$msgIndex]['selected'] ?? null;

        if (!$selected) {
            return;
        }
        $this->purpose = $selected['purpose'] ?? '';
        $this->activeIndex = $msgIndex;
        $this->chatMessages[] = [
            'type' => 'ai',
            'question' => 'Please type in a focus area for generating more survey variations and press Enter.',
            'options' => []
        ];
        $this->chatFlag = 'Please type in focus area for explanation of your survey details and press Enter';
        $this->persistState();
    }

    public function selectTemplate($msgIndex, $templateIndex)
    {
        $this->chatMessages[$msgIndex]['preview'] = $templateIndex;
        $this->chatMessages[$msgIndex]['selected'] =
            $this->chatMessages[$msgIndex]['templates'][$templateIndex];

        $this->selectedTemplate = $this->chatMessages[$msgIndex]['selected'];
        $this->persistState();
    }

    public function finalizeTemplate()
    {
        if (!$this->selectedTemplate) return;
        $response = Http::post($this->url . '/finalize_template', [
            'final_template'      => $this->selectedTemplate,
        ]);
        $this->questions = [];

        foreach ($this->selectedTemplate['questions'] as $q) {
            $this->questions[] = [
                'question_text' => $q['question'],
                'type' => $q['scale_type'],
                'scale' => $this->mapScale($q['scale_type']),
                'design' => $this->mapDesign($q['scale_type']),
                'options' => $q['options'] ?? [],
                'rows' => [],
                'columns' => []
            ];
        }

        $this->saveSurvey();
    }

    public function mapScale($scale)
    {
        return match (strtolower($scale)) {
            'nps' => '1',
            'ces' => '5',
            'csat' => '5',
            'rating' => '5',
            default => 'text',
        };
    }

    public function mapDesign($scale)
    {
        return match (strtolower($scale)) {
            'nps' => '1',
            'ces' => 'emoji',
            'csat' => 'emoji',
            'rating' => 'star',
            default => 'text',
        };
    }

    public function saveSurvey()
    {
        try {
            $surveyTitle = $this->selectedTemplate['title'] ?? 'Untitled Survey';

            $survey = Survey::create([
                'name' => $surveyTitle,
                'client_id' => Auth::id() ?? 1,
                'is_template' => 'Ai',
            ]);

            $this->surveyId = $survey->id;
        } catch (\Exception $e) {
            return;
        }

        DB::beginTransaction();

        try {
            $order = 0;

            foreach ($this->questions as $q) {
                $order++;

                $question = Question::create([
                    'survey_id' => $this->surveyId,
                    'type' => $q['type'],
                    'sort_order' => $order,
                    'question' => $q['question_text'],
                    'scale' => $q['scale'],
                    'design' => $q['design'],
                    'slug' => Str::uuid(),
                ]);

                if (!empty($q['options'])) {
                    foreach ($q['options'] as $option) {
                        Option::create([
                            'question_id' => $question->id,
                            'option' => is_array($option) ? ($option['text'] ?? '') : $option,
                            'option_type' => $q['type'],
                            'image' => null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('create-survey', base64_encode($this->surveyId));
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-ai');
    }
}
