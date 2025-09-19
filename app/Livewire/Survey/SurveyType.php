<?php


namespace App\Livewire\Survey;

use App\Exports\SurveyResponsesExport;
use App\Imports\SurveyImport;
use App\Jobs\SendSurveySms;
use App\Models\ImportLog;
use App\Models\Survey;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class SurveyType extends Component
{
    use WithFileUploads;

    public $file;
    public $survey;
    public $showImportModal = false;
    public $tableName;
    public $table;
    public $importLogs;

    public function mount($surveyId)
    {
        $this->survey = Survey::find($surveyId);
        $this->tableName = "survey_responses_nr_{$surveyId}";
        $this->loadImportLogs();
    }
    public function loadImportLogs()
    {
        $this->importLogs = ImportLog::where('tp', $this->survey->id)->get();

        if ($this->importLogs->isEmpty()) {
            $this->importLogs = collect();
        }
    }
    public function downloadFile()
    {
        $filePath = public_path('excel/survey-users.xlsx');

        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            $this->dispatch('toastr', [
                'type' => 'error',
                'message' => 'File not found!'
            ]);
        }
    }

    public function importFile()
    {
        $this->showImportModal = true;
    }

    public function closeModal()
    {
        $this->showImportModal = false;
        $this->reset('file');
    }

    public function uploadFile()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(
            new SurveyImport(
                $this->tableName,
                $this->survey->id,
                $this->file->getClientOriginalName()
            ),
            $this->file
        );
        $this->file = null;
        $this->showImportModal = false;
            // dd(1);
        $this->js("toastr.success('Template updated successfully.')");
        $this->loadImportLogs();
    }

    public function downloadExcel($surveyId)
    {
        $tableName = "survey_responses_nr_{$surveyId}";

        return Excel::download(new SurveyResponsesExport($tableName), "survey_responses_nr_{$surveyId}.xlsx");
    }
    public function render()
    {
        return view('livewire.survey.survey-type');
    }
}
