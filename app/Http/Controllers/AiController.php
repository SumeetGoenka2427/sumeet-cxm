<?php

namespace App\Http\Controllers;

use App\SMS\SendCustomerCareSms;
use App\SMS\SendSurvey;
use App\SMS\ShortUrlConverter;
use App\SMS\TwoStepVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\FacadesLog;

class AiController extends Controller
{
    public function index()
    {
        return view('ai.index');
    }

    public function demo()
    {
        return view('ai.demo');
    }

    public function demoAi()
    {
        return view('ai.demo-ai');
    }

    public function newChat()
    {
        return view('ai.new-chat');
    }

    public function chat2()
    {
        return view('ai.chat2');
    }

    public function handleQuery(Request $request)
    {
        $request->validate([
            'query' => 'required|string'
        ]);

        $query = $request->input('query');

        try {
            $response = Http::timeout(500)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])
                ->withBody(
                    json_encode(['query' => $query]),
                    'application/json'
                )
                ->post('https://cxm.qdegrees.com/api/query');

            if ($response->failed()) {
                Log::error('Chat API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'query' => $query
                ]);
            }

            if ($response->successful()) {
                return $response->json();
            }

            return response()->json([
                'answer' => 'Sorry, I encountered an error processing your request. Status: ' . $response->status()
            ], $response->status());
        } catch (\Exception $e) {
            Log::error('Chat API Exception', [
                'message' => $e->getMessage(),
                'query' => $query,
                'exception' => $e
            ]);

            return response()->json([
                'answer' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


    public function testSMS()
    {
        $sms = new SendCustomerCareSms();
        $response = $sms
            ->template('ccc')
            ->to(['7014700834'])
            ->send();
        dd($response);
    }
}
