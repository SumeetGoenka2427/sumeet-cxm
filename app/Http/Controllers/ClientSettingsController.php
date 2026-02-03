<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientSettingsController extends Controller
{
    public function index()
    {
        return view('client.settings');
    }
    public function ticketIndex()
    {
        return view('client.ticket');
    }
    public function ticketOverview()
    {
        return view('client.ticket-overview');
    }
    public function alertTemplate()
    {
        return view('client.alert-template');
    }
    public function actionPlanning()
    {
        return view('client.action-planning');
    }
    public function teamSupport()
    {
        return view('client.team-support');
    }
}
