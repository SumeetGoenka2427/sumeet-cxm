<?php

namespace App\Http\Controllers;

use App\Models\Customer;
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
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'required|string|max:20',
            'nps_score'        => 'required|integer|min:0|max:10',
            'delivery_rating' => 'required|string',
            'comments'         => 'nullable|string'
        ]);

        $customer = Customer::create([
            'cust_acc_no' => $this->generateCustomerAccountNo(),
            'cust_name'   => $request->customer_name,
            'phone'       => $request->customer_phone,
        ]);

        $survey = DeliverySurvey::create([
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $request->customer_phone,
            'nps_score'        => $request->nps_score,
            'delivery_rating' => $request->delivery_rating,
            'comments'         => $request->comments,
        ]);

        if ($request->nps_score < 7) {

            $emp_id = 1;

            VocAlert::create([
                'cust_phone'        => $request->customer_phone,
                'cust_id'            => $customer->id,
                'emp_id'            => $emp_id,
                'touchpoint'        => 'NPS Survey',
                'response_date'     => now()->toDateString(),
                'nps_score'         => $request->nps_score,
                // 'category'         => 'Agent Behaviour',
                'subject'           => 'Low NPS – Delivery Feedback',
                'customer_verbatim' => $request->comments,
            ]);
        }
        // app(AgentBehaviourVocController::class)->apiForCategory();

        return redirect()->to('thankyou');
    }

    public function thankyou()
    {
        return view('survey.thankyou');
    }

    private function generateCustomerAccountNo()
    {
        do {
            $accNo = rand(100000, 999999);
        } while (\App\Models\Customer::where('cust_acc_no', $accNo)->exists());

        return $accNo;
    }
}
