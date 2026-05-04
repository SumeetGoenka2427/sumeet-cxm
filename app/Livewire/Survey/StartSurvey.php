<?php

namespace App\Livewire\Survey;

use App\Models\{OtpVerification, Question, Survey, SurveyQuestionLogic, SurveyQuestionsLanguage, SurveyThemingSetting};
use App\SMS\TwoStepVerification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{DB, Schema, Storage};
use Livewire\{Component, WithFileUploads};
use Illuminate\Support\Str;
use App\Http\Controllers\AgentBehaviourVocController;
use App\Http\Controllers\DemoVocAlertController;

class StartSurvey extends Component
{
    use WithFileUploads;

    public int $survey_id;
    public $survey;
    public $selectedScore;
    public $socialSection = false;
    public $hoverRating;
    public $currentQuestions = [];
    public $userInfo = [];
    public $currentQuestionIndex = 0;
    public $completed = false;
    public $selectedTemplate = 'default';
    public string $selectedLanguage = 'en';
    public $device_id, $device_info, $ip_address, $showQuestions = false;
    public $surveyResponse;
    public $infoFields = false;
    public $otpVerificationField = false;
    public $infoFieldsData = [];
    protected $listeners = ['setDeviceInfo', 'startSurvey'];
    public $otp;
    public array $theme = [];
    public $surveyStart = false;
    public $otpTimer = 0; // seconds remaining
    public $otpTimerActive = false;

    public function setHover($value)
    {
        $this->hoverRating = $value;
    }

    public function resetHover()
    {
        $this->hoverRating = null;
    }

    public function setDeviceInfo($data)
    {
        $this->device_id = $data['deviceId'] ?? null;
        $this->device_info = $data['deviceInfo'] ?? null;
    }

    public function startSurvey()
    {
        $rules = [];
        $messages = [];
        foreach ($this->infoFieldsData as $index => $field) {
            if ($field->type == 'number' && $field->otp_verification == true)
                if ($this->surveyStart == false) {
                    return $this->js("toastr.error('Please verify your OTP to start the survey')");
                }
            if (!empty($field->is_required) && $field->is_required) {
                $rules["userInfo.$index"] = 'required';
                $messages["userInfo.$index.required"] = "{$field->label} is required.";
            }
        }
        if (!empty($rules)) {
            $this->validate($rules, $messages);
        }

        $this->setLanguage();
        session([
            'device_id' => $this->device_id,
            'device_info' => $this->device_info,
        ]);

        $this->showQuestions = true;
    }
    public function sendOtp($index)
    {
        $number = $this->userInfo[$index] ?? null;

        $this->validate([
            "userInfo.$index" => ['required', 'regex:/^[6-9]\d{9}$/'],
        ]);

        $otp = rand(100000, 999999);

        $sms = new TwoStepVerification();
        $response = $sms->otp($otp)->template('OTP')->to([$number])->send();

        if (!empty($response['success']) && $response['success'] == 1) {
            OtpVerification::create([
                'survey_id' => $this->survey_id ?? null,
                'mobile_number' => $number,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5),
            ]);

            $this->otpVerificationField = true;
            $this->otpTimer = 60;
            $this->js("toastr.success('OTP sent to $number')");
        } else {
            $this->js("toastr.error('Failed to send OTP. Please try again.')");
        }
    }
    public function decrementOtpTimer()
    {
        if ($this->otpTimer > 0) {
            $this->otpTimer--;
        }
    }
    public function verifyOtp()
    {
        $otpRecord = OtpVerification::where('otp', $this->otp)
            ->where('expires_at', '>', now())
            ->orderBy('id', 'desc')
            ->first();

        if (!$otpRecord) {
            $this->js("toastr.error('Invalid or expired OTP')");
            return;
        }

        $otpRecord->delete();

        $this->js("toastr.success('OTP verified successfully')");
        $this->otpVerificationField = false;
        $this->surveyStart = true;
        $this->otpTimer = 0;
    }

    public function mount($surveyId, $surveyResponse)
    {
        $this->survey_id = $surveyId;
        if (empty($surveyResponse)) {
            $token = Str::upper(Str::random(9));
            $this->surveyResponse = $token;
        } else {
            $this->surveyResponse = $surveyResponse;
        }
        $this->selectedLanguage = session('locale', 'en');
        $this->loadQuestions();
    }

    public function setLanguage()
    {
        if ($this->survey->is_multilingual == 1) {
            session(['locale' => $this->selectedLanguage]);
            app()->setLocale($this->selectedLanguage);
        } else {
            session(['locale' => 'en']);
            app()->setLocale('en');
        }

        $this->loadQuestions();
    }

    public function loadQuestions()
    {
        $updated = DB::table("survey_responses_nr_{$this->survey_id}")
            ->where('tokken', $this->surveyResponse)
            ->update(['is_clicked' => 1]);

        $this->survey = Survey::with('languages', 'surveyBehaviour', 'surveyTheme')
            ->where('is_published', '1')
            ->find($this->survey_id);
        if (!$this->survey) {
            return redirect()->route('error-page');
        }

        $this->selectedTemplate = $this->survey->template;

        // Check info fields first
        if ($this->survey->info_fields != null && empty($this->userInfo)) {
            $this->infoFields = true;
            $this->infoFieldsData = json_decode($this->survey->info_fields);
            $this->showQuestions = false; // important: don't show questions yet
        } else {
            $this->infoFields = false;
            $this->showQuestions = true; // info fields done, show questions
        }
        // Multilingual check (only for translation)
        if ($this->survey->is_multilingual == 1) {
            $hasTranslations = SurveyQuestionsLanguage::where('survey_id', $this->survey_id)->exists();
            if (!$hasTranslations) {
                session()->flash('error', 'First Convert all Languages');
                return redirect()->route('surveyList', ['surveyId' => $this->survey_id]);
            }
        }

        $requiredQuestions = SurveyQuestionLogic::where('survey_id', $this->survey_id)
            ->get()
            ->groupBy('next_question_id')
            ->map(fn($group) => (bool) $group->max('is_required'))
            ->toArray();

        $this->currentQuestions = Question::where('survey_id', $this->survey_id)
            ->orderBy('sort_order')
            ->with(['options', 'nextJumpQuestion'])
            ->get()
            ->map(function ($question) use ($requiredQuestions) {
                $questionData = $this->formatQuestion($question, $requiredQuestions);
                return $this->addQuestionDefaults($questionData);
            })
            ->toArray();

        $this->currentQuestionIndex = 0;
        $this->completed = false;
    }

    protected function formatQuestion($question, $requiredQuestions)
    {
        $translations = $this->getTranslations();

        return [
            'id' => $question->id,
            'type' => $question->type,
            'displayType' => $question->type,
            'scale' => $question->scale,
            'design' => $question->design,
            'slug' => $question->slug,
            'question_text' => $this->getQuestionText($question, $translations),
            'options' => $this->getQuestionOptions($question, $translations),
            'matrixColumn' => $question->options->where('option_type', 'matrix_column')->pluck('option')->toArray(),
            'matrixRow' => $question->options->where('option_type', 'matrix_row')->pluck('option')->toArray(),
            'nextJumpQuestion' => $question->nextJumpQuestion,
            'is_required' => $requiredQuestions[$question->id] ?? false,
        ];
    }

    protected function getTranslations()
    {
        return SurveyQuestionsLanguage::where('survey_id', $this->survey_id)
            ->get()
            ->groupBy('language_code');
    }

    protected function getQuestionText($question, $translations)
    {
        $text = $question->question;

        if ($this->selectedLanguage && isset($translations[$this->selectedLanguage])) {
            $translation = $translations[$this->selectedLanguage]
                ->where('question_id', $question->id)
                ->whereNull('option_id')
                ->first();

            if ($translation) {
                $text = $translation->translated_text;
            }
        }

        return $text;
    }

    protected function getQuestionOptions($question, $translations)
    {
        return $question->options->map(function ($option) use ($translations) {
            $text = $option->option;

            if ($this->selectedLanguage && isset($translations[$this->selectedLanguage])) {
                $translation = $translations[$this->selectedLanguage]
                    ->where('option_id', $option->id)
                    ->first();

                if ($translation) {
                    $text = $translation->translated_text;
                }
            }

            return [
                'id' => $option->id,
                'option' => $text,
                'image' => $option->image ?? null,
            ];
        })->toArray();
    }

    protected function addQuestionDefaults($questionData)
    {
        switch ($questionData['type']) {
            case 'ces':
            case 'csat':
            case 'radio':
            case 'nps':
            case 'text':
            case 'rating':
                $questionData['answer'] = null;
                break;
            case 'datetime':
                $questionData['datetime'] = null;
                break;
            case 'file':
                $questionData['file'] = null;
                break;
            case 'mcq':
            case 'matrix':
                $questionData['selected'] = [];
                break;
        }

        return $questionData;
    }

    public function nextQuestion($answer = null)
    {
        if ($this->completed) return;

        $currentQuestion = $this->currentQuestions[$this->currentQuestionIndex];

        if ($currentQuestion['is_required'] ?? false) {
            $this->validateQuestion($currentQuestion);
        }
        // Store the answer
        $this->storeAnswer($currentQuestion, $answer);

        // 🔥 AUTOSAVE HERE
        $this->saveSingleAnswer(
            $this->currentQuestions[$this->currentQuestionIndex]
        );

        // Handle question jumping logic
        $jumped = $this->handleQuestionJump($currentQuestion, $answer);

        if (!$jumped) {
            $this->moveToNextQuestion();
        }
    }

    protected function validateQuestion($question)
    {
        $this->resetErrorBag();

        $rules = [
            'radio' => ["currentQuestions.{$this->currentQuestionIndex}.answer" => 'required'],
            'nps' => ["currentQuestions.{$this->currentQuestionIndex}.answer" => 'required'],
            'text' => ["currentQuestions.{$this->currentQuestionIndex}.answer" => 'required'],
            'rating' => ["currentQuestions.{$this->currentQuestionIndex}.answer" => 'required'],
            'datetime' => ["currentQuestions.{$this->currentQuestionIndex}.datetime" => 'required'],
            'file' => ["currentQuestions.{$this->currentQuestionIndex}.file" => 'required'],
            'mcq' => ["currentQuestions.{$this->currentQuestionIndex}.selected" => 'required|array|min:1'],
        ];

        if (isset($rules[$question['type']])) {
            $this->validate($rules[$question['type']]);
        }
    }

    protected function storeAnswer($question, $answer)
    {
        switch ($question['type']) {
            case 'ces':
            case 'csat':
            case 'nps':
            case 'radio':
            case 'rating':
                $this->currentQuestions[$this->currentQuestionIndex]['answer'] = $answer;
                break;
            case 'datetime':
                $this->currentQuestions[$this->currentQuestionIndex]['timedate_copy'] = $question['datetime'];
                break;
        }
    }

    protected function handleQuestionJump($question, $answer)
    {
        if ($question['type'] === 'nps') {
            if ($answer > 8) {
                $this->socialSection = true;
            }
            return $this->handleNpsJump($question, $answer);
        } elseif ($question['type'] === 'radio' && $question['nextJumpQuestion']) {
            return $this->handleRadioJump($question, $answer);
        }

        return false;
    }

    protected function handleNpsJump($question, $answer)
    {
        $segment = match (true) {
            $answer >= 0 && $answer <= 6 => 'Detractor(0-6)',
            $answer >= 7 && $answer <= 8 => 'Passive(7-8)',
            $answer >= 9 && $answer <= 10 => 'Promoter(9-10)',
            default => null
        };

        return $this->jumpToQuestion($question, $segment);
    }

    protected function handleRadioJump($question, $answer)
    {
        return $this->jumpToQuestion($question, $answer);
    }

    protected function jumpToQuestion($question, $trigger)
    {
        if (!$trigger || !$question['nextJumpQuestion']) return false;

        $logic = $this->findMatchingLogic($question['nextJumpQuestion'], $trigger);
        if (!$logic) return false;

        $nextQuestionId = is_array($logic) ? ($logic['next_question_id'] ?? null) : $logic->next_question_id;
        if (!$nextQuestionId) return false;

        $targetIndex = collect($this->currentQuestions)->search(fn($q) => $q['id'] === $nextQuestionId);

        if ($targetIndex !== false) {
            $this->currentQuestionIndex = $targetIndex;
            return true;
        }

        $this->completed = true;
        return true;
    }

    protected function findMatchingLogic($logicCollection, $trigger)
    {
        if ($logicCollection instanceof \Illuminate\Support\Collection) {
            return $logicCollection->firstWhere('trigger_option', $trigger);
        } elseif (is_array($logicCollection)) {
            return collect($logicCollection)->firstWhere('trigger_option', $trigger);
        }

        return null;
    }

    protected function moveToNextQuestion()
    {
        $this->currentQuestionIndex++;

        if ($this->currentQuestionIndex >= count($this->currentQuestions)) {
            $this->completed = true;
            // $this->saveResponses();
        }
    }

    protected function saveSingleAnswer($question)
    {

        $value = $this->formatResponseValue($question);
        $baseData = [
            'survey_id'       => $this->survey_id,
            'survey_response' => $this->surveyResponse,
        ];

        $updateData = [
            $question['slug'] => $value,
            'lang_code'       => $this->selectedLanguage,
            'device_id'       => $this->device_id,
            'device_info'     => $this->device_info,
            'updated_at'      => now(),
        ];

        $lastQuestion = $this->currentQuestions[count($this->currentQuestions) - 1] ?? null;


        $insertData = array_merge($updateData, [
            'created_at' => now(),
        ]);
        DB::table("survey_responses_{$this->survey_id}")
            ->updateOrInsert($baseData, $insertData);

        // if ($lastQuestion && $lastQuestion['id'] == $question['id']) {
        //     $agentVoc = new DemoVocAlertController();
        //     $agentVoc->runDailyBehaviourFlow();
        //     $agentVoc->apiForCategory();
        // }

        if ($lastQuestion && $lastQuestion['id'] == $question['id']) {

            $agentVoc = new DemoVocAlertController();

            // survey response table id is the inserted record id
            $responseRow = DB::table("survey_responses_{$this->survey_id}")
                ->where('survey_response', $this->surveyResponse)
                ->first();

            if ($responseRow) {
                $agentVoc->runSingleBehaviourFlow($this->survey_id, $responseRow->id);
            }
        }
    }



    // protected function saveResponses()
    // {
    //     // Map userInfo values with their corresponding field labels
    //     $infoFields = [];
    //     foreach ($this->infoFieldsData as $index => $field) {
    //         $label = $field->label ?? "field_$index";
    //         $infoFields[$label] = $this->userInfo[$index] ?? null;
    //     }

    //     $data = [
    //         'survey_id' => $this->survey['id'],
    //         'survey_response' => $this->surveyResponse,
    //         'lang_code' => $this->selectedLanguage,
    //         'device_id' => $this->device_id,
    //         'device_info' => $this->device_info,
    //         'info_fields' => json_encode($infoFields),
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ];

    //     foreach ($this->currentQuestions as $question) {
    //         $data[$question['slug']] = $this->formatResponseValue($question);
    //     }

    //     DB::table("survey_responses_{$this->survey['id']}")->insert($data);
    // }


    protected function formatResponseValue($question)
    {
        return match ($question['type']) {
            'datetime' => $question['timedate_copy'] ?? null,
            'file' => $this->handleFileUpload($question),
            'mcq', 'matrix' => isset($question['selected']) ? json_encode($question['selected']) : null,
            'radio', 'nps', 'rating', 'ces', 'csat', 'text' => $question['answer'] ?? null,
            default => null,
        };
    }

    protected function handleFileUpload($question)
    {
        if (!isset($question['file']) || !$question['file'] instanceof \Illuminate\Http\UploadedFile) {
            return null;
        }

        try {
            $filename = time() . '_' . $question['file']->getClientOriginalName();
            return Storage::disk('local')->putFileAs(
                "survey_files_{$this->survey['id']}",
                $question['file'],
                $filename
            );
        } catch (\Exception $e) {
            report($e);
            return null;
        }
    }

    public function render()
    {
        return view('livewire.survey.start-survey', [
            'templateView' => "livewire.survey.survey-templates.{$this->selectedTemplate}",
        ]);
    }
}
