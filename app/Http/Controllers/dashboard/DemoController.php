<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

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
}
