<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait SurveyGraphTrait
{
    public function calculateNpsGraph($surveyId, $startDate = null, $endDate = null, $filters = [])
    {
        $resTable = "survey_responses_" . $surveyId;
        $nrTable  = "survey_responses_nr_" . $surveyId;

        $npsQuestion = DB::table('questions')
            ->where('survey_id', $surveyId)
            ->where('type', 'nps')
            ->orderBy('id', 'asc')
            ->first();

        if (!$npsQuestion) {
            return [];
        }

        $slug = $npsQuestion->slug;

        $query = DB::table("$resTable as res");

        //  DATE FILTER
        if ($startDate && $endDate) {
            $query->whereBetween("res.created_at", [
                $startDate . " 00:00:00",
                $endDate . " 23:59:59"
            ]);
        }

        //  NR FILTERS (f1,f2,f3...)
        if (!empty($filters)) {
            $query->join("$nrTable as nr", "nr.id", "=", "res.survey_response");

            foreach ($filters as $level => $valueId) {
                $query->where("nr.f{$level}", $valueId);
            }
        }

        $rows = $query
            ->selectRaw("
            DATE(res.created_at) as date,
            SUM(CASE WHEN CAST(`res`.`$slug` AS SIGNED) BETWEEN 9 AND 10 THEN 1 ELSE 0 END) as promoters,
            SUM(CASE WHEN CAST(`res`.`$slug` AS SIGNED) BETWEEN 0 AND 6 THEN 1 ELSE 0 END) as detractors,
            COUNT(*) as total
        ")
            ->whereNotNull("res.$slug")
            ->where("res.$slug", '!=', '')
            ->groupBy(DB::raw("DATE(res.created_at)"))
            ->orderBy('date', 'asc')
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $total = (int) $row->total;

            $nps = $total > 0
                ? round(($row->promoters / $total) * 100) - round(($row->detractors / $total) * 100)
                : 0;

            $result[] = [
                'date' => $row->date,
                'nps'  => $nps,
                'total_responses' => $total
            ];
        }

        return $result;
    }

    public function calculateCsatGraph($surveyId, $startDate = null, $endDate = null, $filters = [])
    {
        $resTable = "survey_responses_" . $surveyId;
        $nrTable  = "survey_responses_nr_" . $surveyId;

        $csatQuestion = DB::table('questions')
            ->where('survey_id', $surveyId)
            ->where('type', 'csat')
            ->orderBy('id', 'asc')
            ->first();

        if (!$csatQuestion) {
            return [];
        }

        $slug = $csatQuestion->slug;

        $query = DB::table("$resTable as res");

        // DATE FILTER
        if ($startDate && $endDate) {
            $query->whereBetween("res.created_at", [
                $startDate . " 00:00:00",
                $endDate . " 23:59:59"
            ]);
        }

        // NR FILTERS
        if (!empty($filters)) {
            $query->join("$nrTable as nr", "nr.id", "=", "res.survey_response");

            foreach ($filters as $level => $valueId) {
                $query->where("nr.f{$level}", $valueId);
            }
        }

        $rows = $query
            ->selectRaw("
            DATE(res.created_at) as date,
            AVG(CAST(`res`.`$slug` AS DECIMAL(10,2))) as csat,
            COUNT(*) as total
        ")
            ->whereNotNull("res.$slug")
            ->where("res.$slug", '!=', '')
            ->groupBy(DB::raw("DATE(res.created_at)"))
            ->orderBy('date', 'asc')
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $result[] = [
                'date' => $row->date,
                'csat' => round((float) $row->csat, 2),
                'total_responses' => (int) $row->total
            ];
        }

        return $result;
    }

    public function calculateCesGraph($surveyId, $startDate = null, $endDate = null, $filters = [])
    {
        $resTable = "survey_responses_" . $surveyId;
        $nrTable  = "survey_responses_nr_" . $surveyId;

        $cesQuestion = DB::table('questions')
            ->where('survey_id', $surveyId)
            ->where('type', 'ces')
            ->orderBy('id', 'asc')
            ->first();

        if (!$cesQuestion) {
            return [];
        }

        $slug = $cesQuestion->slug;

        $query = DB::table("$resTable as res");

        // DATE FILTER
        if ($startDate && $endDate) {
            $query->whereBetween("res.created_at", [
                $startDate . " 00:00:00",
                $endDate . " 23:59:59"
            ]);
        }

        // NR FILTERS
        if (!empty($filters)) {
            $query->join("$nrTable as nr", "nr.id", "=", "res.survey_response");

            foreach ($filters as $level => $valueId) {
                $query->where("nr.f{$level}", $valueId);
            }
        }

        $rows = $query
            ->selectRaw("
            DATE(res.created_at) as date,
            AVG(CAST(`res`.`$slug` AS DECIMAL(10,2))) as ces,
            COUNT(*) as total
        ")
            ->whereNotNull("res.$slug")
            ->where("res.$slug", '!=', '')
            ->groupBy(DB::raw("DATE(res.created_at)"))
            ->orderBy('date', 'asc')
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $result[] = [
                'date' => $row->date,
                'ces'  => round((float) $row->ces, 2),
                'total_responses' => (int) $row->total
            ];
        }

        return $result;
    }
}
