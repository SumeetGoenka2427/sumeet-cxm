<?php

namespace App\Livewire\Survey;

use App\Exports\SurveyMetadataSampleExport;
use App\Imports\SurveyDataImport;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Survey;
use App\Models\ChannelTemplate;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
class TriggerSurvey extends Component
{
    use WithFileUploads;

    public $step = 1;

    public $survey_id;
    public $channel_type;
    public $template_id;
    public $provider;

    public $surveys = [];
    public $templates = [];

    public $file; // uploaded file
    public $errorsList = [];

    public function mount()
    {
        $this->surveys = Survey::where('client_id', auth()->id())
            ->pluck('name', 'id')
            ->toArray();
    }

    // =========================
    // STEP NAVIGATION
    // =========================
    public function next()
    {
        $this->errorsList = [];

        if ($this->step == 1) {
            $this->validate([
                'survey_id' => 'required',
                'channel_type' => 'required',
            ]);

            $this->templates = ChannelTemplate::where('survey_id', $this->survey_id)
                ->where('channel_type', $this->channel_type)
                ->pluck('template_name', 'id')
                ->toArray();
        }

        if ($this->step == 2) {
            if (!$this->file) {
                $this->errorsList[] = 'Please upload a file';
                return;
            }

            try {
                $data = Excel::toArray([], $this->file);
                $rows = $data[0] ?? [];

                if (count($rows) <= 1) {
                    $this->errorsList[] = 'File is empty or invalid';
                    return;
                }
            } catch (\Throwable $e) {
                $this->errorsList[] = 'Invalid file format';
                return;
            }
        }

        $this->step++;
    }

    public function back()
    {
        $this->step--;
    }

    public function selectChannel($type)
    {
        $this->channel_type = $type;
    }

    // =========================
    // DOWNLOAD SAMPLE
    // =========================
    public function downloadSample()
    {
        return Excel::download(
            new SurveyMetadataSampleExport($this->survey_id),
            'survey_metadata_sample.xlsx'
        );
    }

    // =========================
    // FINAL TRIGGER
    // =========================
    public function startTrigger()
    {
        dd('Trigger started');
        try {
            Excel::import(
                new SurveyDataImport($this->survey_id),
                $this->file
            );
            $this->js("toastr.success('Data imported successfully 🚀')");
        } catch (\Throwable $e) {
            Log::error($e);
            $this->js("toastr.error('Import failed')");
        }
    }

    public function render()
    {
        return view('livewire.survey.trigger-survey');
    }
}
