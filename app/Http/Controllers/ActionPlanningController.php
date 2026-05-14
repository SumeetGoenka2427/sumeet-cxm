<?php

namespace App\Http\Controllers;

use App\Models\AlertTemplate;
use Illuminate\Http\Request;

class ActionPlanningController extends Controller
{
    public function index()
    {
        return view('client.settings');
    }
    public function ticketIndex($id)
    {
        $campaignId = base64_decode($id);
        return view('client.ticket', compact('campaignId'));
    }
    public function ticketOverview($id)
    {
        $id = base64_decode($id);
        return view('client.ticket-overview', compact('id'));
    }
    public function alertTemplate()
    {
        $templates = AlertTemplate::latest()->paginate(10);
        return view('client.alert-template', compact('templates'));
    }
    public function store(Request $request)
    {
        $template = AlertTemplate::create([
            'name' => $request->name,
            'content' => $request->content,
            'priority' => $request->priority,
            'status' => $request->status,
            'channels' => $request->channels
        ]);

        preg_match_all('/{{(.*?)}}/', $request->content, $matches);

        if (!empty($matches[1])) {

            foreach ($matches[1] as $variable) {

                $template->variables()->create([
                    'variable_name' => trim($variable)
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Template created'
        ]);
    }

    public function show($id)
    {
        $template = AlertTemplate::findOrFail($id);

        return response()->json($template);
    }

    public function update(Request $request, $id)
    {
        $template = AlertTemplate::findOrFail($id);

        $template->update([
            'name' => $request->name,
            'content' => $request->content,
            'priority' => $request->priority,
            'status' => $request->status,
            'channels' => $request->channels
        ]);

        $template->variables()->delete();

        preg_match_all('/{{(.*?)}}/', $request->content, $matches);

        if (!empty($matches[1])) {

            foreach ($matches[1] as $variable) {

                $template->variables()->create([
                    'variable_name' => trim($variable)
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Template updated'
        ]);
    }
    public function filter(Request $request)
    {
        $query = AlertTemplate::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->channel) {
            $query->whereJsonContains('channels', $request->channel);
        }

        $templates = $query->latest()->get();

        return view('client.partials.table', compact('templates'))->render();
    }
    public function delete($id)
    {
        AlertTemplate::findOrFail($id)->delete();

        return response()->json([
            'status' => true
        ]);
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

    public function viewCategory()
    {
        return view('client.view-category');
    }

    public function createCategory()
    {
        return view('client.create-category');
    }

    public function subCategory($id = null)
    {
        $decodedId = base64_decode($id);
        return view('client.sub-category', ['categoryId' => $decodedId]);
    }
}
