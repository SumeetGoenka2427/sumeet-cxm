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
    public function summaryDashboard()
    {
        return view('demo.summary-dashboard');
    }
}
