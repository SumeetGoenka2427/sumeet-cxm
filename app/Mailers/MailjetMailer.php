<?php
// app/Mailers/MailjetMailer.php

namespace App\Mailers;

use Exception;
use Illuminate\Support\Facades\View;
use \Mailjet\Resources;

class MailjetMailer
{
    public static function sendEmail($recipientEmail, $recipientName, $data, $htmlPart)
    {
        $mj = new \Mailjet\Client('9b5c15c8b8b02c1904902df6185b540c', 'ae0e38a2e188654e24ee0d53cfd320d7', true, ['version' => 'v3.1']);
        $htmlContent = View::make($htmlPart, ['data' => $data])->render();
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'nps-alert@qdegrees.com',
                        'Name' => 'SurveyCXM'
                    ],
                    'To' => [
                        [
                            'Email' => $recipientEmail,
                            'Name' => $recipientName
                        ]
                    ],
                    'Subject' => $data['subject'],
                    'HTMLPart' => $htmlContent
                ]
            ]
        ];

        $response = $mj->post(Resources::$Email, ['body' => $body]);

        return $response->success();
    }

    public static function sendEmailWithAttachment($recipientEmail, $recipientName, $data, $htmlPart, $filePath)
    {
        $mj = new \Mailjet\Client('9b5c15c8b8b02c1904902df6185b540c', 'ae0e38a2e188654e24ee0d53cfd320d7', true, ['version' => 'v3.1']);
        $htmlContent = View::make($htmlPart, ['data' => $data])->render();
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'nps-alert@qdegrees.com',
                        'Name' => 'SurveyCXM'
                    ],
                    'To' => [
                        [
                            'Email' => $recipientEmail,
                            'Name' => $recipientName
                        ]
                    ],
                    'Subject' => $data['subject'],
                    'HTMLPart' => $htmlContent,
                    'Attachments' => [
                        [
                            'ContentType' => mime_content_type($filePath),
                            'Filename' => basename($filePath),
                            'Base64Content' => base64_encode(file_get_contents($filePath)),
                        ],
                    ],
                ],
            ],
        ];

        $response = $mj->post(Resources::$Email, ['body' => $body]);

        return $response->success();
    }
}
