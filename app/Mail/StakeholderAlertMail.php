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

    public string $empId;
    public string $actionLevel;
    public string $relativeFilePath;

    public function __construct(string $empId, string $actionLevel, string $relativeFilePath)
    {
        $this->empId = $empId;
        $this->actionLevel = $actionLevel;
        $this->relativeFilePath = $relativeFilePath;
    }

    public function build()
    {
        return $this->subject("Stakeholder Alert | {$this->actionLevel}")
            ->view('emails.stakeholder-alert')
            ->attachFromStorageDisk(
                'local',
                $this->relativeFilePath,
                'Employee_Report.pdf'
            );
    }
}
