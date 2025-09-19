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
if (!function_exists('myHash')) {
    function myHash($id)
    {
        $salt = 12345;
        return base64_encode($id ^ $salt);
    }
}

if (!function_exists('myUnhash')) {
    function myUnhash($hashedId)
    {
        $salt = 12345;
        return base64_decode($hashedId) ^ $salt;
    }
}
function clean_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

//format phone numbers
function number_IN($number)
{
    //strip out everything but numbers
    $number =  preg_replace("/[^0-9]/", "", $number);
    //Strip out leading zeros:
    $number = ltrim($number, '0');
    //The default country code
    $default_country_code  = '+91';
    //Check if the number doesn't already start with the correct dialling code:
    if (!preg_match('/^[+]' . $default_country_code . '/', $number)) {
        $number = $default_country_code . $number;
    }
    //return the converted number:
    return $number;
}
