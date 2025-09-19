<?php

namespace App\SMS;

use App\Models\ErrorLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class ShortUrlConverter
{
    public function convertUrl($long_url)
    {
        try {
            $response = Http::post('https://cx.qdeg.in/convertUrl', [
                'url' => $long_url,
                'app' => 'smecxm',
            ]);

            $responseData = $response->json();
            $uri = array_filter(explode('/', $responseData['url']));

            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === true && isset($responseData['url'])) {
                // $uri = 'https://'.$uri[2].'/QDSSUR/'.$uri[3];
                $uri = $uri[2] . '/QDSSUR/' . $uri[3];
                return $uri;
            } else {
                $errorLog = new ErrorLog();
                $errorLog->verdict = $responseData['message'];
                $errorLog->save();
                return 'Error: ' . $responseData['message'];
            }
        } catch (RequestException $e) {
            $errorLog = new ErrorLog();
            $errorLog->verdict = $e->getMessage();
            $errorLog->save();
            return 'Error: ' . $e->getMessage();
        }
    }
}
