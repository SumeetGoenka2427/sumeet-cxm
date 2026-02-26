<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\VocAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CxFestController extends Controller
{
    public function cxSurvey()
    {
        return view('cxdemo.index');
    }

    public function storeUser(Request $r)
    {
        $id = DB::table('cx_responses')->insertGetId([
            'name'  => $r->name,
            'phone' => $r->phone,
            'role'  => $r->role,
        ]);

        return redirect()->route('survey.q1', $id);
    }

    public function skip(Request $request)
    {
        $id = DB::table('cx_responses')->insertGetId([
            'name'  => null,
            'phone' => null,
            'role'  => null,
        ]);

        return redirect()->route('survey.q1', $id);
    }

    public function q1($id)
    {
        return view('cxdemo.nps', compact('id'));
    }

    public function storeQ1(Request $r, $id)
    {
        DB::table('cx_responses')
            ->where('id', $id)
            ->update(['q1_nps' => $r->nps]);
        if ($r->nps > 8) {
            return view('cxdemo.radio-p', compact('id'));
        } else {
            return view('cxdemo.radio-d', compact('id'));
        }
    }

    public function storeQ1Like(Request $r, $id)
    {
        DB::table('cx_responses')
            ->where('id', $id)
            ->update(['q1_like' => $r->q1_like]);

        return redirect("/survey/q3/$id");
    }

    public function storeQ1Improve(Request $r, $id)
    {
        DB::table('cx_responses')
            ->where('id', $id)
            ->update(['q1_improve' => $r->q1_improve]);

        return redirect("/survey/q3/$id");
    }

    public function q3($id)
    {
        return view('cxdemo.csat', compact('id'));
    }

    public function storeQ3(Request $r, $id)
    {
        DB::table('cx_responses')
            ->where('id', $id)
            ->update(['q3_ease' => $r->q3_ease]);

        return redirect("/survey/q4/$id");
    }

    public function q4($id)
    {
        return view('cxdemo.freetext', compact('id'));
    }

    public function storeQ4(Request $r, $id)
    {
        DB::table('cx_responses')
            ->where('id', $id)
            ->update(['q4_text' => $r->q4_text]);

        return redirect("/survey/thankyou/$id");
    }

    public function thankyou($id = null)
    {
        return view('cxdemo.thankyou', compact('id'));
    }

    public function rateDeliverySurvey($id)
    {
        return view('cxdemo.rate-delivery-survey', compact('id'));
    }

    public function storeDeliverySurvey(Request $r, $id)
    {
        static $called = false;

        DB::table('cx_responses')
            ->where('id', $id)
            ->update([
                'delivery_rating'  => $r->delivery_rating,
                'delivery_improve' => $r->delivery_improve,
                'delivery_text'    => $r->delivery_text,
            ]);

        if ($r->delivery_rating > 5) {

            $data = DB::table('cx_responses')->where('id', $id)->first();

            if ($data->phone) {
                $customer = Customer::create([
                    'cust_acc_no' => $this->generateCustomerAccountNo(),
                    'cust_name'   => $data->name ?? "",
                    'phone'       => $data->phone,
                ]);

                VocAlert::create([
                    'cust_phone'        => $data->phone,
                    'emp_id'            => random_int(1, 4),
                    'cust_id'           => $customer->id,
                    'touchpoint'        => 'NPS Survey',
                    'response_date'     => now()->toDateString(),
                    'nps_score'         => $data->q1_nps,
                    'subject'           => 'Low NPS – Delivery Feedback',
                    'customer_verbatim' => $r->delivery_text,
                ]);

                if (!$called) {
                    $called = true;
                    app(AgentBehaviourVocController::class)->apiForCategory();
                }
            }
        }

        return redirect("/survey/thankyou");
    }

    private function generateCustomerAccountNo()
    {
        do {
            $accNo = rand(100000, 999999);
        } while (\App\Models\Customer::where('cust_acc_no', $accNo)->exists());

        return $accNo;
    }
}
