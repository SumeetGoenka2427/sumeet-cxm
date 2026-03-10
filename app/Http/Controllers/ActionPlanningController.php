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
    public function actionPlanningListing()
    {
        return view('client.action-planning-listing');
    }
    public function actionPlanning($id = null)
    {
        $decodeId = base64_decode($id);
        return view('client.action-planning', compact('decodeId'));
    }
    public function teamSupport()
    {
        return view('client.team-support');
    }
    public function teamDetails($id = null)
    {
        $decodedId = base64_decode($id);
        return view('client.team-details', [
            'teamId' => $decodedId
        ]);
    }
    public function escalationMatrix($teamId = null, $id = null)
    {
        $decodedTeamId = base64_decode($teamId);
        $decodedId = base64_decode($id);
        return view('client.escalation-matrix', [
            'teamId' => $decodedTeamId,
            'escId' => $decodedId,
        ]);
    }
}
