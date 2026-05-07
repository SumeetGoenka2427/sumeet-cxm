<?php

namespace App\SMS;

use App\Models\AlertTemplate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendCustomerCareSms
{
    protected $to;
    protected $template;
    protected $baseUrl;

    public function __construct()
    {
        $config = config('sms');

        $this->baseUrl = "http://sms.smsmenow.in/sendsms.jsp"
            . "?user=" . $config['user']
            . "&password=" . $config['api']
            . "&senderid=" . $config['sender']
            . "&responsein=json";
    }

    /**
     * SMS destination setter
     */
    public function to($to)
    {
        if (!is_array($to)) {
            throw new \Exception('Receivers Mobile number parameter must be an Array', 500);
        }

        $numbers = [];
        foreach ($to as $receiver) {
            $numbers[] = number_IN(clean_input($receiver));
        }

        $this->to = implode(',', array_unique($numbers));
        return $this;
    }

    /**
     * Select SMS template from constants
     */
    // public function template($templateKey, array $variables = [])
    // {
    //     $templates =AlertTemplate::find($templateKey);

    //     if (!isset($templates[$templateKey])) {
    //         throw new \Exception('Invalid SMS template key', 500);
    //     }

    //     $message = $templates[$templateKey];

    //     /**
    //      * 1. Detect placeholders like {#alphanumeric#}
    //      */
    //     preg_match_all('/{#(.*?)#}/', $message, $matches);
    //     $placeholders = $matches[1]; // ['alphanumeric']

    //     /**
    //      * 2. If template has placeholders but variables are missing → FAIL
    //      */
    //     if (!empty($placeholders)) {
    //         foreach ($placeholders as $placeholder) {
    //             if (!array_key_exists($placeholder, $variables)) {
    //                 throw new \Exception(
    //                     "Missing SMS variable: {$placeholder}",
    //                     500
    //                 );
    //             }
    //         }
    //     }

    //     /**
    //      * 3. Replace placeholders (if any)
    //      */
    //     foreach ($variables as $key => $value) {
    //         $message = str_replace('{#' . $key . '#}', $value, $message);
    //     }

    //     $this->template = $message;

    //     return $this;
    // }

    public function template($templateKey, array $variables = [])
    {
        $template = AlertTemplate::find($templateKey);

        if (!$template) {
            throw new \Exception('Invalid SMS template key', 500);
        }

        $message = strip_tags($template->content);

        preg_match_all('/{#(.*?)#}/', $message, $matches);

        $placeholders = $matches[1];

        if (!empty($placeholders)) {

            foreach ($placeholders as $placeholder) {

                if (!array_key_exists($placeholder, $variables)) {

                    throw new \Exception(
                        "Missing SMS variable: {$placeholder}",
                        500
                    );
                }
            }
        }

        foreach ($variables as $key => $value) {

            $message = str_replace(
                '{#' . $key . '#}',
                $value,
                $message
            );
        }

        $this->template = $message;
        return $this;
    }

    /**
     * Send SMS
     */
    public function send()
    {
        if (!$this->baseUrl || !$this->to || !$this->template) {
            return ["success" => 0, "data" => "SMS configuration not correct."];
        }

        $response = Http::get(
            $this->baseUrl
                . '&mobiles=' . $this->to
                . '&sms=' . urlencode($this->template)
        )->json();

        $res = collect($response);
        Log::info($res);

        if (isset($res['smslist']['sms']['status'])) {
            if ($res['smslist']['sms']['status'] === 'success') {
                return ["success" => 1, "data" => $res['smslist']['sms']];
            }

            return [
                "success" => 0,
                "data" => $res['smslist']['sms'],
                "message" => $res['smslist']['sms']['reason']
            ];
        }

        return ["success" => 1, "data" => $res['smslist']['sms']];
    }
}
