<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewDashboardController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.dashboard');
    }

    public function testLivewire()
    {
        return view('dashboard.test');
    }

    public function monthOnps()
    {
        return view('dashboard.month-onps');
    }

    public function onboardingNps()
    {
        return view('dashboard.onboarding-nps');
    }

    public function oneGlance()
    {
        return view('dashboard.one-glance-nps');
    }

    public function performanceAsm()
    {
        return view('dashboard.performance-asm');
    }

    public function performanceRsm()
    {
        return view('dashboard.performance-rsm');
    }

    public function performanceZsm()
    {
        return view('dashboard.performance-zsm');
    }

    public function productWiseNps()
    {
        return view('dashboard.product-wise-nps');
    }

    public function regionNps()
    {
        return view('dashboard.region-wise');
    }

    public function cityWiseData($state)
    {
        $state = base64_decode($state);
        return view('dashboard.city-wise-data', compact('state'));
    }

    public function voc()
    {
        return view('dashboard.voc');
    }

    public function benchChart()
    {
        return view('dashboard.bench-chart');
    }

    public function trendChart()
    {
        return view('dashboard.trend-chart');
    }

    public function showMtdYtd()
    {
        return view('dashboard.mtd-ytd');
    }

    public function customerSearch()
    {
        return view('dashboard.customer-search');
    }

    public function storeTriggeredCountFor2024()
    {
        $surveys = Survey::where('is_published', '1')->get();
        $startDate = '2024-01-01';
        $endDate = '2024-12-31';

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;

            $results = DB::select(
                DB::raw('
                    SELECT COUNT(*) AS triggered_count, MONTH(created_at) AS month, YEAR(created_at) AS year, region
                    FROM survey_dynamic_id_' . $surveyId . '_nr
                    WHERE created_at BETWEEN ? AND ?
                    GROUP BY YEAR(created_at), MONTH(created_at), region
                    ORDER BY year, month, region
                '),
                [$startDate, $endDate]
            );

            foreach ($results as $row) {
                DB::table('survey_monthly_triggered_counts')->updateOrInsert(
                    [
                        'survey_id' => $surveyId,
                        'month' => $row->month,
                        'year' => $row->year,
                        'region' => $row->region,
                    ],
                    [
                        'triggered_count' => $row->triggered_count,
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
    }

    public function callDynamicSqlView()
    {
        $value = 'state';
        $this->dynamicSqlView($value);
        return "View(s) created successfully.";
    }

    public function dynamicSqlView($type)
    {
        $surveys = Survey::where('is_published', '1')
            ->whereIn('id', [1, 4, 5, 6, 7, 8])
            ->select('id', 'name')
            ->get();

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;

            $npsSlug = SurveyQuestion::where('survey_id', $surveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            if ($npsSlug) {

                $dropSql = "DROP VIEW IF EXISTS {$type}_wise_{$surveyId}_view;";
                DB::statement($dropSql);

                $sql = "
                CREATE VIEW {$type}_wise_{$surveyId}_view AS
                SELECT
                    nr.survey_response_id,
                    nr.{$type},
                    main.{$npsSlug},
                    MONTH(nr.created_at) AS month,
                    YEAR(nr.created_at) AS year
                FROM
                    survey_dynamic_id_{$surveyId}_nr AS nr
                JOIN
                    survey_dynamic_id_{$surveyId} AS main
                ON
                    nr.survey_response_id = main.survey_response_id
                WHERE
                    nr.created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                    AND main.{$npsSlug} IS NOT NULL
                ";
                DB::statement($sql);
            }
        }
    }

    public function storeNpsAggregate()
    {
        $surveys = Survey::where('is_published', '1')->whereIn('id', [1, 4, 5, 6, 7, 8])->get();
        $startDate = '2024-01-01';
        $endDate = '2024-12-31';

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;
            $responseTable = 'survey_dynamic_id_' . $surveyId;
            $triggeredTable = 'survey_dynamic_id_' . $surveyId . '_nr';

            // Get the NPS question slug
            $npsSlug = SurveyQuestion::where('survey_id', $surveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            // Fetch triggered count data
            $triggeredData = DB::select(
                DB::raw('
                    SELECT COUNT(*) AS triggered_count, MONTH(created_at) AS month, YEAR(created_at) AS year, region
                    FROM ' . $triggeredTable . '
                    WHERE created_at BETWEEN ? AND ?
                    GROUP BY YEAR(created_at), MONTH(created_at), region
                    ORDER BY year, month, region
                '),
                [$startDate, $endDate]
            );

            // Fetch response data
            $responseData = DB::table($responseTable)
                ->select(DB::raw('
                    MONTH(created_at) as month,
                    YEAR(created_at) as year,
                    COUNT(*) as response_count,
                    SUM(CASE WHEN ' . $npsSlug . ' >= 9 THEN 1 ELSE 0 END) as promoters,
                    SUM(CASE WHEN ' . $npsSlug . ' <= 6 THEN 1 ELSE 0 END) as detractors
                '))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull($npsSlug)
                ->groupBy(DB::raw('MONTH(created_at), YEAR(created_at)'))
                ->get();

            // Process each survey response and store aggregate data
            foreach ($responseData as $row) {
                // Find the triggered count for the corresponding month and year
                $triggeredRow = collect($triggeredData)->firstWhere(function ($item) use ($row) {
                    return $item->month == $row->month && $item->year == $row->year;
                });

                $responseCount = $row->response_count;
                $promoters = $row->promoters;
                $detractors = $row->detractors;
                $triggeredCount = $triggeredRow ? $triggeredRow->triggered_count : 0;

                // Calculate NPS score
                $npsScore = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                // Calculate response percentage (capped at 100)
                $responsePercentage = min($triggeredCount > 0 ? ($responseCount / $triggeredCount) * 100 : 0, 100);

                // Insert or update monthly aggregate data
                DB::table('survey_monthly_aggregate')->updateOrInsert(
                    [
                        'survey_id' => $surveyId,
                        'month' => $row->month,
                        'year' => $row->year,
                    ],
                    [
                        'triggered_count' => $triggeredCount,
                        'response_count' => $responseCount,
                        'response_percentage' => round($responsePercentage, 2),
                        'nps_score' => round($npsScore, 2),
                        'promoters' => $promoters, // Store promoter count
                        'detractors' => $detractors, // Store detractor count
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
    }

    public function storeNpsAggregateRegion()
    {
        $surveys = Survey::where('is_published', '1')->whereIn('id', [1, 4, 5, 6, 7, 8])->get();
        $startDate = '2024-01-01';
        $endDate = '2024-12-31';

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;
            $responseTable = 'survey_dynamic_id_' . $surveyId;
            $triggeredTable = 'survey_dynamic_id_' . $surveyId . '_nr';

            $npsSlug = SurveyQuestion::where('survey_id', $surveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            // Fetch triggered count data grouped by region
            $triggeredData = DB::table($triggeredTable)
                ->select(
                    DB::raw('
                    COUNT(*) AS triggered_count,
                    MONTH(created_at) AS month,
                    YEAR(created_at) AS year,
                    region
                ')
                )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('region')
                ->where('region', '<>', '')
                ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at), region'))
                ->get();

            // Fetch response data joined with triggeredTable for region
            $responseData = DB::table($responseTable . ' AS r')
                ->join($triggeredTable . ' AS t', 'r.survey_response_id', '=', 't.survey_response_id')
                ->select(
                    DB::raw('
                    MONTH(r.created_at) AS month,
                    YEAR(r.created_at) AS year,
                    COUNT(r.id) AS response_count,
                    t.region AS region,
                    SUM(CASE WHEN ' . $npsSlug . ' >= 9 THEN 1 ELSE 0 END) AS promoters,
                    SUM(CASE WHEN ' . $npsSlug . ' <= 6 THEN 1 ELSE 0 END) AS detractors
                ')
                )
                ->whereBetween('r.created_at', [$startDate, $endDate])
                ->whereNotNull('t.region') // Exclude rows where region is NULL
                ->where('t.region', '<>', '') // Exclude rows where region is an empty string
                ->whereNotNull($npsSlug)
                ->groupBy(DB::raw('YEAR(r.created_at), MONTH(r.created_at), t.region'))
                ->get();

            foreach ($responseData as $row) {
                $triggeredRow = $triggeredData->firstWhere(function ($item) use ($row) {
                    return $item->month == $row->month && $item->year == $row->year && $item->region == $row->region;
                });

                $responseCount = $row->response_count;
                $promoters = $row->promoters;
                $detractors = $row->detractors;
                $triggeredCount = $triggeredRow ? $triggeredRow->triggered_count : 0;

                $npsScore = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                $responsePercentage = min($triggeredCount > 0 ? ($responseCount / $triggeredCount) * 100 : 0, 100);

                DB::table('survey_monthly_aggregate_region')->updateOrInsert(
                    [
                        'survey_id' => $surveyId,
                        'month' => $row->month,
                        'year' => $row->year,
                        'region' => $row->region,
                    ],
                    [
                        'triggered_count' => $triggeredCount,
                        'response_count' => $responseCount,
                        'response_percentage' => round($responsePercentage, 2),
                        'nps_score' => round($npsScore, 2),
                        'promoters' => $promoters,
                        'detractors' => $detractors,
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
    }

    public function storeNpsAggregateState()
    {
        $surveys = Survey::where('is_published', '1')->whereIn('id', [1, 4, 5, 6, 7, 8])->get();
        $startDate = '2024-01-01';
        $endDate = '2024-12-31';

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;
            $responseTable = 'survey_dynamic_id_' . $surveyId;
            $triggeredTable = 'survey_dynamic_id_' . $surveyId . '_nr';

            $npsSlug = SurveyQuestion::where('survey_id', $surveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            // Fetch triggered count data grouped by region
            $triggeredData = DB::table($triggeredTable)
                ->select(
                    DB::raw('
                    COUNT(*) AS triggered_count,
                    MONTH(created_at) AS month,
                    YEAR(created_at) AS year,
                     UPPER(state) AS state
                ')
                )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('state')
                ->where('state', '<>', '')
                ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at), state'))
                ->get();

            $responseData = DB::table($responseTable . ' AS r')
                ->join($triggeredTable . ' AS t', 'r.survey_response_id', '=', 't.survey_response_id')
                ->select(
                    DB::raw('
                    MONTH(r.created_at) AS month,
                    YEAR(r.created_at) AS year,
                    COUNT(r.id) AS response_count,
                    UPPER(t.state) AS state,
                    SUM(CASE WHEN ' . $npsSlug . ' >= 9 THEN 1 ELSE 0 END) AS promoters,
                    SUM(CASE WHEN ' . $npsSlug . ' <= 6 THEN 1 ELSE 0 END) AS detractors
                ')
                )
                ->whereBetween('r.created_at', [$startDate, $endDate])
                ->whereNotNull('t.state') // Exclude rows where state is NULL
                ->where('t.state', '<>', '') // Exclude rows where state is an empty string
                ->whereNotNull($npsSlug)
                ->groupBy(DB::raw('YEAR(r.created_at), MONTH(r.created_at), t.state'))
                ->get();

            foreach ($responseData as $row) {
                $triggeredRow = $triggeredData->firstWhere(function ($item) use ($row) {
                    return $item->month == $row->month && $item->year == $row->year && $item->state == $row->state;
                });

                $responseCount = $row->response_count;
                $promoters = $row->promoters;
                $detractors = $row->detractors;
                $triggeredCount = $triggeredRow ? $triggeredRow->triggered_count : 0;

                $npsScore = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                $responsePercentage = min($triggeredCount > 0 ? ($responseCount / $triggeredCount) * 100 : 0, 100);

                DB::table('survey_monthly_aggregate_state')->updateOrInsert(
                    [
                        'survey_id' => $surveyId,
                        'month' => $row->month,
                        'year' => $row->year,
                        'state' => $row->state,
                    ],
                    [
                        'triggered_count' => $triggeredCount,
                        'response_count' => $responseCount,
                        'response_percentage' => round($responsePercentage, 2),
                        'nps_score' => round($npsScore, 2),
                        'promoters' => $promoters,
                        'detractors' => $detractors,
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
    }

    public function storeNpsAggregateStateCity()
    {
        $surveys = Survey::where('is_published', '1')->where('id', 4)->get();

        $startDate = '2024-01-01';
        $endDate = now()->toDateString();

        foreach ($surveys as $survey) {
            $surveyId = $survey->id;
            $responseTable = 'survey_dynamic_id_' . $surveyId;
            $triggeredTable = 'survey_dynamic_id_' . $surveyId . '_nr';

            $npsSlug = SurveyQuestion::where('survey_id', $surveyId)
                ->whereIn('question_type', ['NPS_2', 'NPS_1'])
                ->value('question_slug');

            $triggeredData = DB::table($triggeredTable)
                ->select(
                    DB::raw('
                    COUNT(*) AS triggered_count,
                    MONTH(created_at) AS month,
                    YEAR(created_at) AS year,
                    UPPER(state) AS state,
                    UPPER(city) AS city
                ')
                )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('state')
                ->where('state', '<>', '')
                ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at), state, city'))
                ->get();

            $responseData = DB::table($responseTable . ' AS r')
                ->join($triggeredTable . ' AS t', 'r.survey_response_id', '=', 't.survey_response_id')
                ->select(
                    DB::raw('
                    MONTH(r.created_at) AS month,
                    YEAR(r.created_at) AS year,
                    COUNT(r.id) AS response_count,
                    UPPER(t.state) AS state,
                    UPPER(t.city) AS city,
                    SUM(CASE WHEN ' . $npsSlug . ' >= 9 THEN 1 ELSE 0 END) AS promoters,
                    SUM(CASE WHEN ' . $npsSlug . ' <= 6 THEN 1 ELSE 0 END) AS detractors
                ')
                )
                ->whereBetween('r.created_at', [$startDate, $endDate])
                ->whereNotNull('t.state')
                ->where('t.state', '<>', '')
                ->whereNotNull($npsSlug)
                ->groupBy(DB::raw('YEAR(r.created_at), MONTH(r.created_at), t.state, t.city'))
                ->get();

            foreach ($responseData as $row) {
                $triggeredRow = $triggeredData->firstWhere(function ($item) use ($row) {
                    return $item->month == $row->month && $item->year == $row->year && $item->state == $row->state;
                });

                $responseCount = $row->response_count;
                $promoters = $row->promoters;
                $detractors = $row->detractors;
                $triggeredCount = $triggeredRow ? $triggeredRow->triggered_count : 0;

                $npsScore = $responseCount > 0
                    ? (($promoters - $detractors) / $responseCount) * 100
                    : 0;

                $responsePercentage = min($triggeredCount > 0 ? ($responseCount / $triggeredCount) * 100 : 0, 100);

                DB::table('survey_monthly_aggregate_city')->updateOrInsert(
                    [
                        'survey_id' => $surveyId,
                        'month' => $row->month,
                        'year' => $row->year,
                        'state' => $row->state,
                        'city' => $row->city,
                    ],
                    [
                        'triggered_count' => $triggeredCount,
                        'response_count' => $responseCount,
                        'response_percentage' => round($responsePercentage, 2),
                        'nps_score' => round($npsScore, 2),
                        'promoters' => $promoters,
                        'detractors' => $detractors,
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
    }
}
