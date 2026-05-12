<?php

namespace App\Livewire\dashboard;

use App\Models\Campaign;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Traits\SurveyScoreTrait;

class DashboardCampaign extends Component
{
    use WithPagination;
    use SurveyScoreTrait;

    protected $paginationTheme = 'bootstrap';
    public $totalTriggerd = 0;
    public $totalRecived = 0;
    public $avgResponseRate;

    // public function calculateStats($campaigns)
    // {
    //     foreach ($campaigns as $campaign) {

    //         $campaign->total_triggered = 0;
    //         $campaign->total_response = 0;

    //         foreach ($campaign->surveys as $survey) {
    //             $nrTable = 'survey_responses_nr_' . $survey->id;

    //             if (Schema::hasTable($nrTable)) {
    //                 $triggerCount = DB::table($nrTable)->where('is_triggered', 1)->count();
    //                 $campaign->total_triggered += $triggerCount;
    //             }

    //             $table = 'survey_responses_' . $survey->id;

    //             if (Schema::hasTable($table)) {
    //                 $responseCount = DB::table($table)->count();
    //                 $campaign->total_response += $responseCount;
    //             }
    //         }

    //         $campaign->response_rate = $campaign->total_triggered > 0
    //             ? round(($campaign->total_response / $campaign->total_triggered) * 100, 1)
    //             : 0;
    //         $this->totalTriggerd += $campaign->total_triggered;
    //         $this->totalRecived += $campaign->total_response;
    //     }
    //     $this->avgResponseRate = $this->totalTriggerd > 0
    //         ? round(($this->totalRecived / $this->totalTriggerd) * 100, 1)
    //         : 0;
    // }


    public function calculateStats($campaigns)
    {

        $this->totalTriggerd = 0;
        $this->totalRecived = 0;

        foreach ($campaigns as $campaign) {

            $campaign->total_triggered = 0;
            $campaign->total_response = 0;
            $campaign->score = 0;
            $campaign->score_type = '';

            foreach ($campaign->surveys as $survey) {

                $nrTable = 'survey_responses_nr_' . $survey->id;
                $srTable = 'survey_responses_' . $survey->id;

                if (Schema::hasTable($nrTable)) {
                    $triggerCount = DB::table($nrTable)->where('is_triggered', 1)->count();
                    $campaign->total_triggered += $triggerCount;
                }

                if (Schema::hasTable($srTable)) {
                    $responseCount = DB::table($srTable)->count();
                    $campaign->total_response += $responseCount;
                }

                // Score Calculation Survey Wise
                $scoreData = $this->getSurveyScoreByType($survey->id);
                $campaign->score = $scoreData['score'];
                // $campaign->score_type = strtoupper($scoreData['type']);
            }

            $campaign->response_rate = $campaign->total_triggered > 0
                ? round(($campaign->total_response / $campaign->total_triggered) * 100, 1)
                : 0;

            $this->totalTriggerd += $campaign->total_triggered;
            $this->totalRecived += $campaign->total_response;
        }

        $this->avgResponseRate = $this->totalTriggerd > 0
            ? round(($this->totalRecived / $this->totalTriggerd) * 100, 1)
            : 0;
    }

    public function render()
    {
        $userId = Auth::user()->id;
        $campaigns = Campaign::where('status', '1')->where('client_id', $userId)->with(['surveys.questions'])->paginate(5);
        $this->calculateStats($campaigns);
        return view('livewire.dashboard.dashboard-campaign', compact('campaigns'));
    }
}
