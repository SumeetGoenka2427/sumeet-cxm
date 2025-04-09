<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
}
