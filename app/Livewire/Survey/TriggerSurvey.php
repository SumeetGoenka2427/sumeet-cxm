<?php

namespace App\Livewire\Survey;

use App\Exports\SurveyMetadataSampleExport;
use App\Imports\SurveyDataImport;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Survey;
use App\Models\ChannelTemplate;
use App\Models\SurveyTrigger;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;

class TriggerSurvey extends Component
{
    use WithPagination;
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
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->surveys = Survey::where('client_id', auth()->id())
            ->pluck('name', 'id')
            ->toArray();
    }


    // STEP NAVIGATION
    public function next()
    {
        // Reset errors for a fresh attempt
        $this->errorsList = [];

        // --- STEP 1: Basic Selection Validation ---
        if ($this->step == 1) {
            $this->validate([
                'survey_id' => 'required',
                'channel_type' => 'required',
            ]);

            // Fetch templates based on selected channel
            $this->templates = ChannelTemplate::where('survey_id', $this->survey_id)
                ->where('channel_type', $this->channel_type)
                ->pluck('template_name', 'id')
                ->toArray();
        }

        // --- STEP 2: File & Data Content Validation ---
        if ($this->step == 2) {
            // 1. Check if file is uploaded
            if (!$this->file) {
                $this->js("toastr.error('Please upload a file before proceeding')");
                return;
            }

            try {
                // 2. Read file data
                $data = Excel::toArray([], $this->file);
                $rows = $data[0] ?? [];

                // 3. Check if file has data (excluding header)
                if (count($rows) <= 1) {
                    $this->js("toastr.error('The uploaded file is empty or invalid')");
                    return;
                }

                // 4. Remove header row to validate data rows
                $header = array_shift($rows);
                $validationErrors = [];

                foreach ($rows as $index => $row) {
                    $contactValue = trim($row[0] ?? ''); // Assuming Phone/Email is the first column
                    $rowNum = $index + 2; // +2 offset for Excel (index starts at 0 + header row)

                    // Check for empty values
                    if (empty($contactValue)) {
                        $validationErrors[] = "Row {$rowNum}: Contact field is empty.";
                    }
                    // Validate Email
                    elseif ($this->channel_type === 'email') {
                        if (!filter_var($contactValue, FILTER_VALIDATE_EMAIL)) {
                            $validationErrors[] = "Row {$rowNum}: '{$contactValue}' is not a valid email.";
                        }
                    }
                    // Validate Phone (SMS/WhatsApp)
                    else {
                        // Regex for Indian Phone Numbers: Optional +91 followed by 10 digits
                        if (!preg_match('/^(\+91[\-\s]?)?[0-9]{10}$/', $contactValue)) {
                            $validationErrors[] = "Row {$rowNum}: '{$contactValue}' is not a valid phone number.";
                        }
                    }

                    // Limit toastr count to prevent UI clutter
                    if (count($validationErrors) >= 3) {
                        $validationErrors[] = "Additional errors found. Please check your file.";
                        break;
                    }
                }

                // 5. If errors exist, fire toastr and STOP
                if (count($validationErrors) > 0) {
                    foreach ($validationErrors as $error) {
                        $this->js("toastr.error(" . json_encode($error) . ")");
                    }
                    return;
                }
            } catch (\Throwable $e) {
                Log::error('File Validation Error: ' . $e->getMessage());
                $this->js("toastr.error('Error reading file format. Please use .xlsx or .csv')");
                return;
            }
        }

        // --- PROCEED ---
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

    // DOWNLOAD SAMPLE
    public function downloadSample()
    {
        return Excel::download(
            new SurveyMetadataSampleExport($this->survey_id),
            'survey_metadata_sample.xlsx'
        );
    }

    // FINAL TRIGGER
    public function startTrigger()
    {
        try {

            $data = Excel::toArray([], $this->file);
            $rows = $data[0] ?? [];
            $totalRecords = max(count($rows) - 1, 0);

            $trigger = SurveyTrigger::create([
                'client_id' => auth()->id(),
                'survey_id' => $this->survey_id,
                'channel_type' => $this->channel_type,
                'provider' => $this->provider,
                'template_id' => $this->template_id,
                'total_records' => $totalRecords,
                'status' => 'processing',
            ]);

            Excel::import(
                new SurveyDataImport($this->survey_id),
                $this->file
            );

            $trigger->update([
                'status' => 'completed'
            ]);

            $this->js("toastr.success('Trigger completed 🚀')");
        } catch (\Throwable $e) {

            Log::error($e);

            if (isset($trigger)) {
                $trigger->update([
                    'status' => 'failed'
                ]);
            }

            $this->js("toastr.error('Trigger failed')");
        }
    }

    public function render()
    {
        $triggers = SurveyTrigger::where('client_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('livewire.survey.trigger-survey', [
            'triggers' => $triggers
        ]);
    }
}
