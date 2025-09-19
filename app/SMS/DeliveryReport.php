<?php
namespace App\SMS;
use Illuminate\Support\Facades\Http;

class DeliveryReport
{
    protected $messageId;
    protected $baseUrl;

    public function __construct()
    {
        $config = config('sms');
        $this->baseUrl = "http://sms.smsmenow.in/getDLR.jsp?userid=".$config['user']."&password=".$config['api']."&responsein=json&messageid=";
    }

    /**
     * SMS message id to check.
     * @param $messageId
     */
    public function id($id)
    {
        $this->messageId = $id;
        return $this;
    }


    /**
     * SMS Status trigger function.
     */
    public function check()
    {
        if (!$this->messageId || !$this->baseUrl) {
            return ["success" => 0, "data" => 'SMS configuration not correct.'];
        }
        $res = Http::get($this->baseUrl.$this->messageId)->json();
        return ["success" => 1, "data" => $res[0]];

         // success
        // array:2 [▼ // app\Http\Controllers\IndexPageController.php:29
        //     "success" => 1
        //     "data" => array:8 [▼
        //         "statuscode" => "1111"
        //         "senderid" => "QDSSUR"
        //         "clientsmsid" => "956795892"
        //         "deliverystatus" => "DELIVRD"
        //         "deliverytime" => "2023-05-06 17:28:32"
        //         "messageid" => "836789004"
        //         "mobileno" => "+919950000111"
        //         "status" => "Found Delivery Report"
        //     ]
        // ]
    }
}


// use App\SMS\DeliveryReport;
// $report = new DeliveryReport();

// Checking SMS Status
// $response = $report->id('836789004')->check();
