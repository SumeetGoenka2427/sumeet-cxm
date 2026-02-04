<?php

namespace App\SMS;

use Illuminate\Support\Facades\Http;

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
    public function template($templateKey)
    {
        $templates = config('constants.SMS_TEMPLATES');

        if (!isset($templates[$templateKey])) {
            throw new \Exception('Invalid SMS template key', 500);
        }

        $this->template = $templates[$templateKey];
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
