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

    public function dashboardSnapshot($id)
    {
        $campaignId = base64_decode($id);
        return view('dashboard.snapshot', compact('campaignId'));
    }

    public function sentimentAnalysis($id)
    {
        $campaignId = base64_decode($id);
        return view('dashboard.sentiment-analysis', compact('campaignId'));
    }

    public function trendAnalysis($id)
    {
        $campaignId = base64_decode($id);
        return view('dashboard.trend-analysis', compact('campaignId'));
    }

    public function customerVocs($id)
    {
        $campaignId = base64_decode($id);
        return view('dashboard.customer-vocs', compact('campaignId'));
    }
}
