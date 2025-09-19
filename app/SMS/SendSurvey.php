<?php

namespace App\SMS;

use Illuminate\Support\Facades\Http;

class SendSurvey
{
    protected $to;
    protected $link;
    protected $template;
    protected $baseUrl;
    protected $clientName;
    public function __construct()
    {
        $config = config('sms');
        $this->baseUrl = "http://sms.smsmenow.in/sendsms.jsp?user=" . $config['user'] . "&password=" . $config['api'] . "&senderid=" . $config['sender'] . "&responsein=json";
        // Optional Params
        // accusage=1&unicode=1&scheduletime=yyyy-mm-dd hh:mm:ss&clientsmsid=2007&responsein=csv&shorturl=1
    }

    /**
     * SMS destination setter function.
     * @param $to
     */
    public function to($to)
    {
        if (is_array($to)) {
            $temp = [];
            foreach ($to as $key => $receiver) {
                $temp[] = number_IN(clean_input($receiver));
            }
            $this->to = implode(',', array_unique($temp));
            return $this;
        } else {
            throw new \Exception('Receivers Mobile number parameter must be an Array', 500);
        }
    }

    /**
     * SMS destination setter function.
     * @param $to
     */
    public function link($link)
    {
        $this->link = $link;
        return $this;
    }
    public function clientName($clientName)
    {
        $this->clientName = $clientName;
        return $this;
    }

    public function template($template)
    {
        $templates = config('constants.SMS_TEMPLATES');
        $this->template = strtr($templates[$template], array('{$link}' => $this->link, '{$client}' => $this->clientName));
        return $this;
    }

    /**
     * SMS trigger function.
     */
    public function send()
    {
        if (!$this->baseUrl || !$this->to || !$this->link) {
            return ["success" => 0, "data" => 'SMS configuration not correct.'];
        }
        // dd($this->baseUrl.'&mobile='.$this->to.'&sms='.$this->template);
        $res = Http::get($this->baseUrl . '&mobiles=' . $this->to . '&sms=' . urlencode($this->template))->json();
        $res = collect($res);
        if (isset($res['smslist']['sms']['status'])) {
            if ($res['smslist']['sms']['status'] == "success") {
                return ["success" => 1, "data" => $res['smslist']['sms']];
            } else {
                return ["success" => 0, "data" => $res['smslist']['sms'], 'message' => $res['smslist']['sms']['reason']];
            }
        } else {
            return ["success" => 1, "data" => $res['smslist']['sms']];
            // if($res['smslist']['sms']['status'] == "success"){
            // } else {
            //     return ["success" => 0, "data" => $res['smslist']['sms'], 'message' => $res['smslist']['sms']['reason']];
            // }
        }


        // Success
        // array:1 [▼ // app\SMS\SendSurvey.php:58
        //     "smslist" => array:1 [▼
        //         "sms" => array:6 [▼
        //         "reason" => "success"
        //         "code" => "000"
        //         "clientsmsid" => 1848593150
        //         "messageid" => 300
        //         "mobileno" => "+919950000111"
        //         "status" => "success"
        //         ]
        //     ]
        // ]

        // Failed
        // array:1 [▼ // app\SMS\SendSurvey.php:56
        //     "smslist" => array:1 [▼
        //         "sms" => array:6 [▼
        //         "reason" => "InvalidMobileNumber"
        //         "code" => 1003
        //         "clientsmsid" => 0
        //         "messageid" => -1
        //         "mobileno" => "+9199500111"
        //         "status" => "error"
        //         ]
        //     ]
        // ]
    }
}


// use App\SMS\SendSurvey;
// $sms = new SendSurvey();
// $response = $sms->link('qdeg.in/g3CuhRT')->template('sample')->to(['9950000111'])->send();
// dd($response);
