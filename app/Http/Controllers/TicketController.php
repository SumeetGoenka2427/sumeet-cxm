<?php

namespace App\Http\Controllers;

use App\Mailers\MailjetMailer;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class TicketController extends Controller
{
    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'issue_type' => 'required',
                'priority_level' => 'required',
                'subject' => 'required',
                'issue_details' => 'required',
            ]);

            $ticket = Ticket::create([
                'issue_type' => $request->issue_type,
                'priority_level' => $request->priority_level,
                'subject' => $request->subject,
                'issue_details' => $request->issue_details,
                'client_email' => $request->client_email,
                'user_id' => 1,
            ]);

            $admin = User::where('id', 1)->first();

            if (!$admin) {
                Log::error('Admin user not found. Cannot send ticket notification.');
                return redirect()->back()->with('error', 'Failed to create ticket. Admin not found.');
            }

            $admin->notify(new TicketCreatedNotification($ticket));

            // $this->sendTicketMail($admin->email, $ticket);
            // For testing purposes, sending email to a hardcoded email address
            $this->sendTicketMail('sumeet.goenka@qdegrees.org', $ticket);

            return redirect()->back()->with('success', 'Ticket created successfully!');
        } catch (Exception $e) {
            Log::error('Error creating ticket: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'An error occurred while creating the ticket.');
        }
    }

    public function sendTicketMail($email, $ticket)
    {
        try {
            $htmlView = 'tickets.ticket-notification';
            $mailData = [
                'subject' => "Ticket Created: " . $ticket->subject,
                'client_subject' => $ticket->subject,
                'priority' => $ticket->priority_level,
                'issue_type' => $ticket->issue_type,
                'issue_details' => $ticket->issue_details,
                'client_email' => $ticket->client_email,
            ];

            if (!MailjetMailer::sendEmail($email, 'User', $mailData, $htmlView)) {
                throw new Exception('Mail sending failed.');
            }

            Log::info('Ticket email sent successfully to: ' . $email);
        } catch (Exception $e) {
            Log::error('Error sending ticket email: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}
