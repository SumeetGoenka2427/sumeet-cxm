<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use Livewire\Component;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class SurveyList extends Component
{
    public $surveys;
    public $showModal = false;
    public $surveyName = '';
    public $detailedPage;
    public $isPublish = false;

    public $showTemplateModal = false;
    public $selectedTemplate;
    public $surveyId;

    public function mount()
    {
        $this->loadSurveys();
    }

    public function loadSurveys()
    {
        $userId = Auth::id();
        if (!$userId) {
            $this->surveys = collect();
            return;
        }
        $this->surveys = Survey::where('client_id', $userId)->get();
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset('surveyName');
    }

    public function saveSurvey()
    {
        $this->validate([
            'surveyName' => 'required|string|max:255',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            abort(403);
        }

        $survey = Survey::create([
            'name' => $this->surveyName,
            'client_id' => $userId,
            'detailed_page' => $this->detailedPage,
        ]);

        $this->closeModal();
        $this->loadSurveys();

        return redirect()->route(
            $this->detailedPage ? 'survey-landing' : 'create-survey',
            ['surveyId' => base64_encode($survey->id)]
        );
    }

    public function openTemplateModal($survey_id)
    {
        $this->surveyId = $survey_id;
        $this->selectedTemplate = Survey::where('id', $survey_id)->value('template');
        $this->showTemplateModal = true;
    }
    public function published($value)
    {
        if ($value &&  $this->isPublish === true) {
            $survey = Survey::find($value);
            $survey->is_published = 1;
            $survey->update();
            
            $this->ensureResponseTableExists($value);
        } else {
            $survey = Survey::find($value);
            $survey->is_published = 0;
            $survey->update();
            $this->isPublish = false;
        }
    }
    protected function ensureResponseTableExists($surveyId)
    {
        $tableName = "survey_responses_{$surveyId}";

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function ($table) {
                $table->id();
                $table->unsignedBigInteger('survey_id')->nullable();
                $table->string('lang_code', 45)->nullable();
                $table->string('device_id', 100)->nullable();
                $table->string('ip_address', 255)->nullable();
                $table->string('device_info', 500)->nullable();
                $table->timestamps();
            });
        }

        // Add columns for each question
        $questions = Question::where('survey_id', $surveyId)->pluck('slug');
        foreach ($questions as $slug) {
            if (!Schema::hasColumn($tableName, $slug)) {
                Schema::table($tableName, function ($table) use ($slug) {
                    $table->text($slug)->nullable();
                });
            }
        }
    }
    public function closeTemplateModal()
    {
        $this->showTemplateModal = false;
    }
    public function saveTemplate()
    {
        $this->validate([
            'selectedTemplate' => 'required',
        ]);

        Survey::where('id', $this->surveyId)
            ->update(['template' => $this->selectedTemplate]);

        $this->showTemplateModal = false;
        $this->js("toastr.success('Template updated successfully.')");
    }
    public function render()
    {
        return view('livewire.survey.survey-list');
    }
}
