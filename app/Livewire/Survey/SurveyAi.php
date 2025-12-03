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
    public $directChat = [];
    public $finalAnswers = [];
    public $activeIndex = null;
    public $chatFlag = '';
    public $focusArea = '';

    public $selectedTemplate = null;

    public $url;

    public function mount()
    {
        // $this->url = "http://192.168.15.60:5000";
        $this->url = "https://surveyai.qdegrees.com";
    }

    public function genrateQuestionFlow($surveyType)
    {
        try {
            $this->isTyping = true;
            $this->typeOfSurvey = $surveyType;
            $this->chatOn = true;
            $this->finalAnswers = [];
            $this->chatMessages = [];
            $this->steps = [];
            $this->currentStep = 0;
            $this->finalAnswers[] = $surveyType;

            $response = Http::post($this->url . '/generate_question_flow', [
                'user_input' => $surveyType
            ]);

            $this->isTyping = false;
            $data = $response->json();

            $this->steps = collect($data['question_flow'] ?? [])
                ->filter(fn($item) => isset($item['options']))
                ->values()
                ->toArray();

            if (empty($this->steps)) return;

            $this->addAiMessage($this->steps[0]);
        } catch (\Exception $e) {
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
        }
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
                if ($answer) $finalString .= "{$question} → {$answer}, ";
            }

            $directChat = implode(',', $this->directChat);
            $inputString = $directChat . ',' . $finalString;

            if ($this->chatFlag) {
                $response = Http::post($this->url . '/generate_more_surveys', [
                    'survey_type' => $inputString,
                    'focus_area'  => $this->focusArea
                ]);

                $new = $response->json()['templates'] ?? [];
                $this->chatFlag = '';
                $this->activeIndex = null;
            } else {
                $response = Http::post($this->url . '/generate_survey', [
                    'user_input' => $inputString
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

            $this->selectedTemplate = $new[0] ?? null;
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

        $this->isTyping = true;
        $this->dispatch('generateMoreQueued');
    }

    #[On('generateMoreQueued')]
    public function runGenerateMore()
    {
        $this->generateSurvey();
    }
    public function generateMoreLoad()
    {
        $this->activeIndex = '2';
        $this->chatFlag = 'Please type in focus area for explanation of your survey details and press Enter';
    }
    public function selectTemplate($msgIndex, $templateIndex)
    {
        $this->chatMessages[$msgIndex]['preview'] = $templateIndex;
        $this->chatMessages[$msgIndex]['selected'] =
            $this->chatMessages[$msgIndex]['templates'][$templateIndex];

        $this->selectedTemplate = $this->chatMessages[$msgIndex]['selected'];
    }

    public function finalizeTemplate()
    {
        if (!$this->selectedTemplate) return;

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
