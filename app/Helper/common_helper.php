<?php

function getNpsAnalysisData()
{
    $demoController = new \App\Http\Controllers\dashboard\DemoController();
    $apiResponse = $demoController->getNpsAnalysisData();
    return $apiResponse;
}
