<?php

function getNpsAnalysisData()
{
    try {
        $demoController = new \App\Http\Controllers\dashboard\DemoController();
        $apiResponse = $demoController->getNpsAnalysisData();
        return $apiResponse;
    } catch (\Exception $e) {
        \Log::error('NPS Analysis Data Error: ' . $e->getMessage());
        return null;
    }
}
