<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrosstabController extends Controller
{
    public function index()
    {
        $surveys = Survey::where('is_published', '1')->get();
        return view('crosstab.index', compact('surveys'));
    }

    public function generate(Request $request)
    {
        $row = $request->input('row');
        $column = $request->input('column');
        $surveyId = 1;

        if (!$row && !$column && !$surveyId) {
            return back()->withErrors(['error' => 'Invalid input.']);
        }

        $table = 'survey_calculation_' . $surveyId;
        $columns = DB::table($table)
            ->distinct()
            ->pluck($column)
            ->toArray();

        $query = DB::table($table)
            ->select(
                $row,
                $column,
                DB::raw("SUM(CASE WHEN nps >= 9 THEN 1 ELSE 0 END) as promoters"),
                DB::raw("SUM(CASE WHEN nps <= 6 THEN 1 ELSE 0 END) as detractors"),
                DB::raw("COUNT(*) as total_respondents")
            )
            ->groupBy($row, $column)
            ->get();

        $crosstab = [];
        foreach ($query as $record) {
            $nps = ($record->promoters - $record->detractors) / $record->total_respondents * 100;
            $crosstab[$record->$row][$record->$column] = round($nps, 2);
        }

        return view('crosstab.generate', compact('crosstab', 'columns', 'row', 'column'));
    }
}
