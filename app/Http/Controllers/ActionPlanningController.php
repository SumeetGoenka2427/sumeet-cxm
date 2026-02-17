<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActionPlanningController extends Controller
{
    public function index()
    {
        return view('client.settings');
    }
    public function ticketIndex()
    {
        return view('client.ticket');
    }
    public function ticketOverview($id)
    {
        $id = base64_decode($id);
        return view('client.ticket-overview', compact('id'));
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
