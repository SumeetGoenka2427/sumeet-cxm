<?php

namespace App\Http\Controllers\Survey;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class TriggerSurveyController extends Controller
{
    public function triggerSurvey()
    {

        return view('survey.trigger-survey');
<<<<<<< HEAD
=======
    }
    public function smsChannel()
    {

        return view('survey.sms-channel');
>>>>>>> 61f00d9ae09381482c925f2e8d9ee44d06f8ccda
    }
}
