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
    public string $instanceCount;

    public function __construct(string $empId, string $actionLevel, string $relativeFilePath, string $instanceCount)
    {
        $this->empId = $empId;
        $this->actionLevel = $actionLevel;
        $this->relativeFilePath = $relativeFilePath;
        $this->instanceCount = $instanceCount;
    }

    public function build()
    {
        return $this->subject("Stakeholder Alert | {$this->actionLevel}")
            ->view('emails.stakeholder-alert', [
                'empId' => $this->empId,
                'actionLevel' => $this->actionLevel,
                'instanceCount' => $this->instanceCount,
            ])
            ->attachFromStorageDisk(
                'local',
                $this->relativeFilePath,
                'Employee_Report.pdf'
            );
    }
}
