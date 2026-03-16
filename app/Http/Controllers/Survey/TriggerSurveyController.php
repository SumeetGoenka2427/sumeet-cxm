<?php

namespace App\Http\Controllers\Survey;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class TriggerSurveyController extends Controller
{
    public function triggerSurvey()
    {

        return view('survey.trigger-survey');
    }
    public function smsChannel()
    {

        return view('survey.sms-channel');
    }
    public function whatsappChannel()
    {

        return view('survey.whatsapp-channel');
    }
    public function emailChannel()
    {

        return view('survey.email-channel');
    }
    public function transaction()
    {

        return view('survey.transaction');
    }
    public function triggerSurveyExcel()
    {

        return view('survey.trigger-survey-excel');
    }
}
