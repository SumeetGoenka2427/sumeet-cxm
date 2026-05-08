<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\SurveyQuestionLogic;
use App\Models\Option;
use App\Models\Survey;
use Illuminate\Support\Facades\DB;

class KeyAnalytics extends Component
{
    public $surveyId;
    public $question;
    public $responseTable = '';
    public $results = [];
    public $surveyName;
    public $showModal = false;
    public $selectedItems = [];
    public $optionId = '';
    public $selectedType;
    public $campaignId;
    public $start_date, $end_date, $filters = [];

    protected $listeners = ['filtersApplied' => 'handleFilters', 'channelPerformanceNpsSummaryExcelEvent' => 'channelPerformanceNpsSummaryExcel'];


    public function mount($campaignId = 5)
    {
        $this->campaignId = $campaignId;
        $surveyData = DB::table('campaign_survey')->where('campaign_id', $campaignId)->where('is_filter', 1)->first();
        $this->surveyId = $surveyData->survey_id;
        $this->surveyName = Survey::find($this->surveyId)->name;
        $this->responseTable = 'survey_responses_' . $this->surveyId;
    }

    public function render()
    {
        $this->results = $this->getQuestionResults();
        return view('livewire.key-analytics');
    }

    // public function getQuestionResults()
    // {
    //     $questions = Question::where('survey_id', $this->surveyId)->with('nextJumpQuestion')->where('type', 'nps')->first();

    //     foreach ($questions->nextJumpQuestion as $logicQuestion) {
    //         $nextQuestion = $logicQuestion->nextQuestion;
    //         $questionSlug = $nextQuestion->slug;
    //         $overAllResonseCount = \DB::table($this->responseTable)->count();
    //         $options = Option::where('question_id', $nextQuestion->id)->get();
    //         foreach ($options as $option) {
    //             $responseCount = \DB::table($this->responseTable)->where($questionSlug, $option->id)->count();
    //             $result[$logicQuestion->trigger_option][] = [
    //                 'baseQuestion' => $logicQuestion->trigger_option,
    //                 'question' => $nextQuestion->question,
    //                 'option' => $option->option,
    //                 'option_id' => $nextQuestion->id . '_' . $option->id,
    //                 'response_count' => $responseCount,
    //                 'response_percentage' => $overAllResonseCount > 0 ? round(($responseCount / $overAllResonseCount) * 100, 2) : 0
    //             ];
    //         }
    //     }
    //     return $result;
    // }

    public function getQuestionResults()
    {
        $result = [];

        $questions = Question::where('survey_id', $this->surveyId)
            ->with('nextJumpQuestion.nextQuestion')
            ->where('type', 'nps')
            ->first();

        if (!$questions) {
            return [];
        }

        $baseQuery = DB::table($this->responseTable);

        if ($this->start_date && $this->end_date) {
            $baseQuery->whereBetween("{$this->responseTable}.created_at", [
                $this->start_date . " 00:00:00",
                $this->end_date . " 23:59:59"
            ]);
        }

        if (!empty($this->filters)) {
            $nrTable = "survey_responses_nr_" . $this->surveyId;

            $baseQuery->join("$nrTable as nr", "nr.id", "=", "{$this->responseTable}.survey_response");

            foreach ($this->filters as $level => $valueId) {
                $baseQuery->where("nr.f{$level}", $valueId);
            }
        }

        $npsSlug = $questions->slug;

        $overAllResonseCount = (clone $baseQuery)
            ->whereNotNull("{$this->responseTable}.{$npsSlug}")
            ->where("{$this->responseTable}.{$npsSlug}", '!=', '')
            ->count();

        foreach ($questions->nextJumpQuestion as $logicQuestion) {

            $nextQuestion = $logicQuestion->nextQuestion;
            if (!$nextQuestion) continue;

            $questionSlug = $nextQuestion->slug;

            $options = Option::where('question_id', $nextQuestion->id)->get();

            foreach ($options as $option) {

                $responseQuery = (clone $baseQuery)
                    ->whereNotNull("{$this->responseTable}.{$npsSlug}")
                    ->where("{$this->responseTable}.{$npsSlug}", '!=', '')
                    ->where("{$this->responseTable}.{$questionSlug}", $option->id);

                if ($logicQuestion->trigger_option == 'Promoter(9-10)') {
                    $responseQuery->whereBetween(DB::raw("CAST(`{$npsSlug}` AS SIGNED)"), [9, 10]);
                } elseif ($logicQuestion->trigger_option == 'Passive(7-8)') {
                    $responseQuery->whereBetween(DB::raw("CAST(`{$npsSlug}` AS SIGNED)"), [7, 8]);
                } elseif ($logicQuestion->trigger_option == 'Detractor(0-6)') {
                    $responseQuery->whereBetween(DB::raw("CAST(`{$npsSlug}` AS SIGNED)"), [0, 6]);
                }

                $responseCount = $responseQuery->count();

                $result[$logicQuestion->trigger_option][] = [
                    'baseQuestion' => $logicQuestion->trigger_option,
                    'question' => $nextQuestion->question,
                    'option' => $option->option,
                    'option_id' => $nextQuestion->id . '_' . $option->id,
                    'response_count' => $responseCount,
                    'response_percentage' => $overAllResonseCount > 0
                        ? round(($responseCount / $overAllResonseCount) * 100, 2)
                        : 0
                ];
            }
        }

        // Detractor -> Passive -> Promoter
        $orderedResult = [];
        $order = ['Detractor(0-6)', 'Passive(7-8)', 'Promoter(9-10)'];

        foreach ($order as $key) {
            if (isset($result[$key])) {
                $orderedResult[$key] = $result[$key];
            }
        }

        return $orderedResult;
    }

    public function loadDetails($optionId)
    {
        $this->selectedItems = $this->getSubQuestionResults($optionId);
        $this->showModal = true;
    }

    // public function getSubQuestionResults($optionId)
    // {
    //     $explodeQus = explode('_', $optionId);
    //     $logicQuestion = SurveyQuestionLogic::where('question_id', $explodeQus[0])->where('trigger_option', $explodeQus[1])->with('nextQuestion')->first();
    //     $nextQuestion = $logicQuestion->nextQuestion;
    //     $questionSlug = $nextQuestion->slug;
    //     $this->selectedType = $logicQuestion->nextQuestion->question;
    //     $overAllResonseCount = \DB::table($this->responseTable)->whereNotNull($questionSlug)->count();
    //     $options = Option::where('question_id', $nextQuestion->id)->get();

    //     foreach ($options as $option) {
    //         $responseCount = \DB::table($this->responseTable)->where($questionSlug, $option->id)->count();
    //         $result[] = [
    //             'option' => $option->option,
    //             'response_count' => $responseCount,
    //             'response_percentage' => $overAllResonseCount > 0 ? round(($responseCount / $overAllResonseCount) * 100) : 0
    //         ];
    //     }

    //     return $result;
    // }

    public function getSubQuestionResults($optionId)
    {
        $explodeQus = explode('_', $optionId);

        $logicQuestion = SurveyQuestionLogic::where('question_id', $explodeQus[0])
            ->where('trigger_option', $explodeQus[1])
            ->with('nextQuestion')
            ->first();

        if (!$logicQuestion || !$logicQuestion->nextQuestion) {
            return [];
        }

        $nextQuestion = $logicQuestion->nextQuestion;
        $questionSlug = $nextQuestion->slug;

        $this->selectedType = $nextQuestion->question;

        // baseQuery with filters
        $baseQuery = DB::table($this->responseTable);

        // date filter
        if ($this->start_date && $this->end_date) {
            $baseQuery->whereBetween("{$this->responseTable}.created_at", [
                $this->start_date . " 00:00:00",
                $this->end_date . " 23:59:59"
            ]);
        }

        // metadata filters (NR table)
        if (!empty($this->filters)) {
            $nrTable = "survey_responses_nr_" . $this->surveyId;

            $baseQuery->join("$nrTable as nr", "nr.id", "=", "{$this->responseTable}.survey_response");

            foreach ($this->filters as $level => $valueId) {
                $baseQuery->where("nr.f{$level}", $valueId);
            }
        }

        // total response count after filters
        $overAllResonseCount = (clone $baseQuery)
            ->whereNotNull("{$this->responseTable}.{$questionSlug}")
            ->count();

        $options = Option::where('question_id', $nextQuestion->id)->get();

        $result = [];

        foreach ($options as $option) {

            $responseCount = (clone $baseQuery)
                ->where("{$this->responseTable}.{$questionSlug}", $option->id)
                ->count();

            $result[] = [
                'option' => $option->option,
                'response_count' => $responseCount,
                'response_percentage' => $overAllResonseCount > 0
                    ? round(($responseCount / $overAllResonseCount) * 100, 2)
                    : 0
            ];
        }

        return $result;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function handleFilters($data)
    {
        $this->start_date = $data['start_date'] ?? null;
        $this->end_date   = $data['end_date'] ?? null;
        $this->filters    = $data['filters'] ?? [];

        $this->results = $this->getQuestionResults();
    }

    public function channelPerformanceNpsSummaryExcel()
    {
        $data = $this->getQuestionResults();
        dd('working : excel data design not pending', $data);
    }
}
