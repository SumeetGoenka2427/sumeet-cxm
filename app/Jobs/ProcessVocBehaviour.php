<?php

namespace App\Jobs;

use App\Http\Controllers\DemoVocAlertController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessVocBehaviour implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $surveyId;
    public $responseId;

    public function __construct($surveyId, $responseId)
    {
        $this->surveyId = $surveyId;
        $this->responseId = $responseId;
    }

    public function handle()
    {
        $agentVoc = new DemoVocAlertController();
        $agentVoc->runSingleBehaviourFlow($this->surveyId, $this->responseId);
    }
}
