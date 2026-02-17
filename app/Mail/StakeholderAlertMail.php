<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StakeholderAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $empId,
        public string $actionLevel,
        public ?string $relativeFilePath,
        public int $instanceCount,
        public string $viewTemplate
    ) {}

    public function build()
    {
        $mail = $this->subject("Agent Behaviour Alert | {$this->actionLevel}")
            ->view($this->viewTemplate)
            ->with([
                'empId' => $this->empId,
                'actionLevel' => $this->actionLevel,
                'instanceCount' => $this->instanceCount,
            ]);

        if ($this->relativeFilePath) {
            $mail->attachFromStorageDisk(
                'local',
                $this->relativeFilePath,
                'Employee_Report.pdf'
            );
        }

        return $mail;
    }
}
