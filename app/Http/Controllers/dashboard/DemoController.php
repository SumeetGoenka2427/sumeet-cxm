<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DemoController extends Controller
{
    public function index()
    {
        return view('demo.dashboard');
    }

    public function sentimentChart()
    {
        return view('demo.sentiment-chart');
    }

    public function summaryDashboard()
    {
        return view('demo.summary-dashboard');
    }

    public function crosstab()
    {
        return view('demo.crosstab');
    }

    public function insightSelector()
    {
        return view('demo.insight-selector');
    }

    public function npsSearch()
    {
        return view('demo.nps-search');
    }

    public function socialMediaTabs()
    {
        return view('demo.social-media-tabs');
    }

    public function aiAnalysis()
    {
        return view('demo.ai-analysis');
    }

    public function quadrant()
    {
        return view('demo.quadrant');
    }

    public function getNpsAnalysisData()
    {
        $url = "https://surveycxm.qdegrees.com/run_sequence";

        try {
            $response = Http::timeout(10)->post($url);

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('API call failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('API call exception', [
                'message' => $e->getMessage()
            ]);
            return null;
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = auth()->id();

        Feedback::create($validated);

        return response()->json(['message' => 'Feedback submitted successfully.']);
    }

    public function createTableLike($oldTable, $newTable)
    {
        $sql = "CREATE TABLE `$newTable` LIKE `$oldTable`";
        DB::statement($sql);
    }

    public function makeTable()
    {
        // Get questions with IDs
        $questions = Question::where('survey_id', 4)->pluck('question', 'id');

        // Create new table from base table
        $this->createTableLike('survey_responses', 'survey_responses_2');

        // Loop through questions and add columns
        foreach ($questions as $id => $questionText) {
            // Take first 6 alphanumeric chars
            $prefix = substr(preg_replace('/[^A-Za-z0-9]/', '', $questionText), 0, 6);

            // Make a safe column name
            $columnName = strtolower($prefix . '_' . $id);

            // Alter table to add column (TEXT type for answers)
            $sql = "ALTER TABLE `survey_responses_2` ADD COLUMN `$columnName` TEXT NULL";
            DB::statement($sql);
        }
    }
    public function getZones()
    {
        $spreadsheet = IOFactory::load(public_path('excel/demo-data.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $zones = collect($rows)->skip(1)->pluck(0)->unique()->values(); // Column A = Zone

        return response()->json($zones);
    }

    public function getStates(Request $request)
    {
        $zone = $request->query('zone');

        $spreadsheet = IOFactory::load(public_path('excel/demo-data.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $states = collect($rows)->skip(1)
            ->filter(fn($row) => $row[0] === $zone)
            ->pluck(1) // Column B = State
            ->unique()->values();

        return response()->json($states);
    }

    public function getJourneys(Request $request)
    {
        $state = $request->query('state');

        $spreadsheet = IOFactory::load(public_path('excel/demo-data.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $journeys = collect($rows)->skip(1)
            ->filter(fn($row) => $row[1] === $state)
            ->pluck(2) // Column C = Journey
            ->unique()->values();

        return response()->json($journeys);
    }

    public function getTouchpoints(Request $request)
    {
        $state = $request->query('state');
        $journey = $request->query('journey');

        $spreadsheet = IOFactory::load(public_path('excel/demo-data.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $touchpoints = collect($rows)->skip(1)
            ->filter(fn($row) => $row[1] === $state && $row[2] === $journey)
            ->map(function ($row) {
                return [
                    'touchpoint' => $row[3],
                    'total_triggered' => $row[4],
                    'response_count' => $row[5],
                    'response_percent' => $row[6],
                    'nps_score' => $row[7],
                    'promoter' => $row[8],
                    'promoter_percent' => $row[9],
                    'clicks' => $row[10],
                    'click_percent' => $row[11],
                ];
            })->values();

        return response()->json($touchpoints);
    }
}
