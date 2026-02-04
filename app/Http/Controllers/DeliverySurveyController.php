<?php

namespace App\Http\Controllers;

use App\Models\DeliverySurvey;
use App\Models\VocAlert;
use Illuminate\Http\Request;

class DeliverySurveyController extends Controller
{
    public function create()
    {
        return view('survey.delivery-survey');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'nps_score' => 'required|integer|min:0|max:10',
            'delivery_rating' => 'required|string',
            'comments' => 'nullable|string'
        ]);

        DeliverySurvey::create($request->all());

        if ($request->nps_score < 7) {
            $emp_id = rand(1, 5);
            VocAlert::create([
                'cust_phone'        => $request->customer_phone,
                'emp_id'            => $emp_id,
                'touchpoint'        => 'Delivery',
                'response_date'     => now()->toDateString(),
                'nps_score'         => $request->nps_score,
                'subject'           => 'Low NPS – Delivery Feedback',
                'customer_verbatim' => $request->comments,
            ]);
        }

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
