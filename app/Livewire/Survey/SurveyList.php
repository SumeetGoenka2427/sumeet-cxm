<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use Livewire\Component;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\WithPagination;

class SurveyList extends Component
{
    use WithPagination;

    public $showModal = false;
    public $surveyName = '';
    public $detailedPage;
    public $surveyType;
    public $isPublish = false;
    public $creationType = null;
    public $showTemplateModal = false;
    public $selectedTemplate;
    public $surveyId;
    public $filtPublished = '';
    public $search = '';

    public $perPage = 10;

    public $showSampleModal = false;
    public $sampleNumber;


    protected $queryString = [
        'search' => ['except' => ''],
        'filtPublished' => ['except' => ''],
        'surveyType' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public function mount() {}

    public function openSampleModal()
    {
        $this->reset('sampleNumber');
        $this->showSampleModal = true;
    }

    public function closeSampleModal()
    {
        $this->showSampleModal = false;
    }

    public function sendSampleSurvey()
    {
        $this->validate([
            'sampleNumber' => 'required|numeric'
        ]);

        return redirect()->to(
            url('handleSample/' . $this->sampleNumber)
        );
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingFiltPublished()
    {
        $this->resetPage();
    }

    public function updatingSurveyType()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['surveyName', 'detailedPage']);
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


        if ($this->detailedPage == '1') {
            $redirectUrl = 'survey-other-config';
        } elseif ($this->detailedPage == '3') {
            $redirectUrl = 'survey-ai';
        } else {
            $redirectUrl = 'create-survey';
        }

        return redirect()->route(
            $redirectUrl,
            ['surveyId' => base64_encode($survey->id)]
        );
        $this->closeModal();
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

        if (!$survey) {
            return;
        }

        $survey->is_published = $survey->is_published == '1' ? '0' : '1';
        $survey->save();

        if ($survey->is_published == '1') {
            $this->ensureResponseTableExists($surveyId);
            $this->ensureNrTableExists($surveyId);
        }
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

    public function openTemplatesPage($type)
    {
        if ($type == 'template') {
            $this->closeModal();
            return redirect()->route('survey.templates');
        } elseif ($type == 'ai') {
            $this->closeModal();
            return redirect()->route('survey-ai', ['reset' => 1]);
        }
    }

    public function closeTemplateModal()
    {
        $this->showTemplateModal = false;
        $this->reset(['selectedTemplate', 'surveyId']);
    }

    public function saveTemplate()
    {
        $this->validate([
            'selectedTemplate' => 'required',
        ]);

        Survey::where('id', $this->surveyId)
            ->update(['template' => $this->selectedTemplate]);

        $this->closeTemplateModal();
        session()->flash('message', 'Template updated successfully.');
    }

    public function render()
    {
        $userId = Auth::id();

        $query = Survey::query()
            ->where('client_id', $userId)
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->filtPublished !== '', fn($q) => $q->where('is_published', $this->filtPublished))
            ->when($this->surveyType, fn($q) => $q->where('type', $this->surveyType))
            ->latest();

        $surveys = $query->paginate($this->perPage);
        return view('livewire.survey.survey-list', compact('surveys'));
    }
}
