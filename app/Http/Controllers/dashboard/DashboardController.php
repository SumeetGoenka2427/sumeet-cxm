<?php

namespace App\Http\Controllers\dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboardCampaign()
    {
        return view('dashboard.campaign');
    }

    public function dashboardSnapshot()
    {
        return view('dashboard.snapshot');
    }

    public function sentimentAnalysis()
    {
        return view('dashboard.sentiment-analysis');
    }

    public function trendAnalysis()
    {
        return view('dashboard.trend-analysis');
    }

    public function customerVocs()
    {
        return view('dashboard.customer-vocs');
    }
}
