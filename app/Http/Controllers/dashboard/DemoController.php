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

    public function responseAnalysis()
    {
        return view('demo.response-analysis');
    }

    public function aiPopup()
    {
        return view('demo.ai-analysis');
    }

    public function tree()
    {
        return view('story-telling.tree');
    }

    public function house()
    {
        return view('story-telling.house');
    }

    // public function quadrant()
    // {
    //     return view('story-telling.quadrent');
    // }

    public function story_360()
    {
        return view('story-telling.360view');
    }

    public function loyalty()
    {
        return view('story-telling.loyalty-shift');
    }
    public function quadrant()
    {
        return view('demo.quadrant');
    }

    public function getNpsAnalysisData()
    {
        $url = "https://demopopup.qdegrees.com/IDFCAI/run_sequence";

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

    public function googleReviews()
    {
        $rating = 4.3;
        $user_ratings_total = 250;
        $relevantReviews = [
            [
                "author_name" => "aayushi chauhan",
                "author_url" => "https://www.google.com/maps/contrib/113694364856464102330/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjVeL_Qjgm_TdsRf6tAECAJp5sL6gSV1fmWLEo2Qh0AleMEMcEM=s128-c0x00000000-cc-rp-mo",
                "rating" => 5,
                "relative_time_description" => "3 years ago",
                "text" => "I have been in QDegrees since 6 months and found myself fortunate to get opportunities to grow my skills. HR department is all time ready to solve the problems. The environment of the team is very friendly. Best place to work in Jaipur",
                "time" => 1643807051,
                "translated" => false
            ],
            [
                "author_name" => "Ankit Luhadiya",
                "author_url" => "https://www.google.com/maps/contrib/115469386294933931433/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a/ACg8ocLMt3mNq7psyf2Me52kVPGvPScq3zcM81O2PdbIvdwiwVcklg=s128-c0x00000000-cc-rp-mo",
                "rating" => 5,
                "relative_time_description" => "4 months ago",
                "text" => "Wonderful journey so far.. full of insightful learnings everyday along with great mentorship :-)",
                "time" => 1737549220,
                "translated" => false
            ],
            [
                "author_name" => "Krishan",
                "author_url" => "https://www.google.com/maps/contrib/100209359028073417692/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjUk4nxYR3qYztnUisKN10Mb7oGqqSq0wCpXTqFIVyOnxqN1_lpF=s128-c0x00000000-cc-rp-mo",
                "rating" => 5,
                "relative_time_description" => "2 years ago",
                "text" => "A year ago, I was looking for a company like #QDegrees, where I could grow and level up my management skills. Fortunately, I found them!\n\nSince then, it's been a rewarding experience to be part of the #QDegrees team. Not only have I developed my professional abilities, but also forged great relationships with colleagues.\n\nIf you’re looking to join an amazing team and pursue your career goals, have a look at the #QDegrees opportunity! We’re all in this together; let's make the most of it!",
                "time" => 1683872987,
                "translated" => false
            ],
            [
                "author_name" => "Satyam Kumar",
                "author_url" => "https://www.google.com/maps/contrib/114321264338732425486/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjX-dK4ZicKFGhoX9dQ44ksDp39bLcQ4jQ-o4pHG5ku3tMYu1AV3=s128-c0x00000000-cc-rp-mo-ba4",
                "rating" => 5,
                "relative_time_description" => "3 weeks ago",
                "text" => "Very decent and seating of employees is be in the queue.",
                "time" => 1746143736,
                "translated" => false
            ],
            [
                "author_name" => "Vaibha V Sharma",
                "author_url" => "https://www.google.com/maps/contrib/114512055188391772780/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjUuZgIJGzVPOVE8h40yTMeDy1LH3Z84coNoXGU7Iz_TzbTAIBJN=s128-c0x00000000-cc-rp-mo",
                "rating" => 1,
                "relative_time_description" => "9 months ago",
                "text" => "I wish I could have the optionnog giving negative review bcz the manager gurdeep specifically he is very annoying and back stabber and accounts teams do not properly provide the salary and manager like gurdeep don't help . I received my fnf after 2 months .",
                "time" => 1722609105,
                "translated" => false
            ]
        ];

        $newestReviews = [
            [
                "author_name" => "Mohanchandra Pant",
                "author_url" => "https://www.google.com/maps/contrib/108896833896825731607/reviews",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjWNaZ4P4V3Hr2cN2F4QbGlSE0zn73xQ0u0LevucBUDfF70E6xE=s128-c0x00000000-cc-rp-mo-ba2",
                "rating" => 5,
                "relative_time_description" => "2 weeks ago",
                "text" => "",
                "time" => 1746785844,
                "translated" => false
            ],
            [
                "author_name" => "Satyam Kumar",
                "author_url" => "https://www.google.com/maps/contrib/114321264338732425486/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjX-dK4ZicKFGhoX9dQ44ksDp39bLcQ4jQ-o4pHG5ku3tMYu1AV3=s128-c0x00000000-cc-rp-mo-ba4",
                "rating" => 5,
                "relative_time_description" => "3 weeks ago",
                "text" => "Very decent and seating of employees is be in the queue.",
                "time" => 1746143736,
                "translated" => false
            ],
            [
                "author_name" => "DEEPENDRA DIXIT",
                "author_url" => "https://www.google.com/maps/contrib/110418710266295722495/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a/ACg8ocLjcKauyBKt92BVVWwAiAVvpAgWcZ_ab8WKDGQo5pNBFewBQg=s128-c0x00000000-cc-rp-mo",
                "rating" => 5,
                "relative_time_description" => "4 months ago",
                "text" => "Wonderfull experience with qdegrees and management is also really good",
                "time" => 1737550329,
                "translated" => false
            ],
            [
                "author_name" => "Sumit Thadani",
                "author_url" => "https://www.google.com/maps/contrib/104153758247900816476/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjWzI_HPl068jd8QwzRQWC7ZKf_6pEFExo15XsT1hVfpI_b0COg0=s128-c0x00000000-cc-rp-mo",
                "rating" => 5,
                "relative_time_description" => "4 months ago",
                "text" => "Wonderful experience with Qdegreees",
                "time" => 1737550206,
                "translated" => false
            ],
            [
                "author_name" => "RIMA BARURI",
                "author_url" => "https://www.google.com/maps/contrib/101652905709078728446/reviews",
                "language" => "en",
                "original_language" => "en",
                "profile_photo_url" => "https://lh3.googleusercontent.com/a-/ALV-UjXi3gPKBNtXwaH_HqE0lDVOf6UdazP8gFx1MdqAHEKenxf2Ifo=s128-c0x00000000-cc-rp-mo",
                "rating" => 5,
                "relative_time_description" => "4 months ago",
                "text" => "Good organisation to work with, happy environment",
                "time" => 1737550017,
                "translated" => false
            ]
        ];

        return view('demo.google-review', compact('rating', 'user_ratings_total', 'relevantReviews', 'newestReviews'));
    }

    public function getPlaceDetails()
    {
        $placeId = 'ChIJmW_ssgy0bTkRJ1BAARUboWU';
        $apiKey = env('GOOGLE_MAPS_API_KEY');

        $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
            'place_id' => $placeId,
            'fields' => 'rating,reviews',
            'reviews_sort' => 'newest',
            'key' => $apiKey,
        ]);

        if ($response->successful()) {
            return $response->json();
        } else {
            return response()->json(['error' => 'API request failed'], $response->status());
        }
    }

    public function topWordsPerMonth()
    {
        return view('demo.keyword-trends');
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
