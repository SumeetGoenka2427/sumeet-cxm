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
    public $surveyType;
    public $isPublish = false;

    public $showTemplateModal = false;
    public $selectedTemplate;
    public $surveyId;
    public $filtPublished;
    public $search = '';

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

        $query = Survey::where('client_id', $userId);

        if ($this->filtPublished != '') {
            $query->where('is_published', $this->filtPublished);
        }

        if ($this->surveyType) {
            $query->where('type', $this->surveyType);
        }

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $this->surveys = $query->get();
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
    public $showConfig = []; // store state of expanded configs

    public function toggleConfig($surveyId)
    {
        $this->showConfig[$surveyId] = !($this->showConfig[$surveyId] ?? false);
    }
    public function openTemplateModal($survey_id)
    {
        $this->surveyId = $survey_id;
        $this->selectedTemplate = Survey::where('id', $survey_id)->value('template');
        $this->showTemplateModal = true;
    }
    public function published($surveyId)
    {
        $survey = Survey::find($surveyId);

        if (! $survey) {
            return;
        }

        $survey->is_published = $survey->is_published == '1' ? '0' : '1';
        $survey->save();

        if ($survey->is_published == '1') {
            $this->ensureResponseTableExists($surveyId);
            $this->ensureNrTableExists($surveyId);
        }

        $this->loadSurveys();
    }


    protected function ensureResponseTableExists($surveyId)
    {
        $tableName = "survey_responses_{$surveyId}";

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function ($table) {
                $table->id();
                $table->unsignedBigInteger('survey_id')->nullable();
                $table->string('survey_response', 45)->nullable();
                $table->string('lang_code', 45)->nullable();
                $table->string('device_id', 100)->nullable();
                $table->longText('device_info')->nullable();
                $table->json('info_fields')->nullable();
                $table->timestamps();
            });
        } else {
            // ensure base columns exist (in case structure changes later)
            $baseColumns = [
                'survey_id' => 'unsignedBigInteger',
                'survey_response' => 'string',
                'lang_code' => 'string',
                'device_id' => 'string',
                'device_info' => 'longText',
                'info_fields' => 'json',
            ];

            foreach ($baseColumns as $col => $type) {
                if (!Schema::hasColumn($tableName, $col)) {
                    Schema::table($tableName, function ($table) use ($col, $type) {
                        $table->$type($col)->nullable();
                    });
                }
            }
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

    protected function ensureNrTableExists($surveyId)
    {
        $tableName = "survey_responses_nr_{$surveyId}";

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function ($table) {
                $table->id();
                $table->string('name', 50)->nullable();
                $table->string('number', 15)->nullable();
                $table->tinyInteger('is_click')->default(0)->nullable(false);
                $table->tinyInteger('is_triggered')->default(0)->nullable(false);
                $table->string('tokken', 10)->nullable();
                $table->timestamps();
            });
        } else {
            // ensure columns exist if new ones are added later
            $columns = [
                'name' => fn($table) => $table->string('name', 50)->nullable(),
                'number' => fn($table) => $table->string('number', 15)->nullable(),
                'is_click' => fn($table) => $table->tinyInteger('is_click')->default(0)->nullable(false),
                'is_triggered' => fn($table) => $table->tinyInteger('is_triggered')->default(0)->nullable(false),
                'tokken' => fn($table) => $table->string('tokken', 10)->nullable(),
            ];

            foreach ($columns as $col => $definition) {
                if (!Schema::hasColumn($tableName, $col)) {
                    Schema::table($tableName, function ($table) use ($definition) {
                        $definition($table);
                    });
                }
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
