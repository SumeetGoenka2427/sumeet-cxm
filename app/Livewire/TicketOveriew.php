<?php

namespace App\Livewire;

use App\Models\ActionPlanningRule;
use App\Models\AlertTemplate;
use App\Models\ProdcutReviewConversation;
use App\Models\Team;
use App\Models\TicketAssignment;
use App\Models\VocAlert;
use App\Models\VocTicketConversation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Mail;

class TicketOveriew extends Component
{
    use WithFileUploads;

    public $attachments = [];
    public $id;
    public $assgineId;
    public $vocTracker;
    public $agents = [];
    public $selectedAgent = null;
    public $replyMessage = '';
    public $showAllConversations = false;
    public function prepareReply()
    {
        $this->replyMessage = '';
    }
    public function showAllChats()
    {
        $this->showAllConversations = true;
    }

    public function mount($id)
    {
        $this->id = $id;

        $this->vocTracker = VocAlert::with([
            'customer',
            'conversationsReview.members.user',
            'assignedUsers'
        ])->findOrFail($id);

        $isAdmin = strtolower(getAuthRole()) === 'admin';

        // ✅ ONLY NON-ADMIN CHECK ASSIGNMENT
        if (!$isAdmin) {

            $isAssigned = $this->vocTracker->assignedUsers
                ->contains('id', auth()->id());

            if (!$isAssigned) {
                session()->flash('error', 'You are not assigned to this ticket.');
                return redirect()->route('ticket-index');
            }

            // ✅ PICK LOGIC ONLY FOR NON-ADMIN
            if (!$this->vocTracker->picked_by) {

                $this->vocTracker->update([
                    'picked_by' => auth()->id(),
                    'picked_at' => now(),
                    'status' => 2
                ]);
            } elseif ($this->vocTracker->picked_by != auth()->id()) {

                session()->flash('error', 'This ticket is already picked by another user.');
                return redirect()->route('ticket-index');
            }
        }

        // ✅ ADMIN SKIPS ALL ABOVE LOGIC

        // LOAD TEAM
        $categoryMap = DB::table('master_categories')
            ->pluck('id', 'name')
            ->toArray();

        $category_id = $categoryMap[$this->vocTracker->category] ?? null;

        $team = Team::whereRaw("FIND_IN_SET(?, category)", [$category_id])
            ->with('members.user')
            ->first();

        $this->agents = [];

        if ($team) {
            foreach ($team->members as $member) {
                if ($member->user) {
                    $this->agents[] = (object)[
                        'emp_id' => $member->user->id,
                        'name' => $member->user->name,
                        'email' => $member->user->email
                    ];
                }
            }
        }
    }
    // public function assignAgent()
    // {
    //     if (!$this->selectedAgent) return;

    //     // insert into pivot
    //     TicketAssignment::firstOrCreate([
    //         'ticket_id' => $this->vocTracker->id,
    //         'user_id' => $this->selectedAgent
    //     ]);

    //     // update status
    //     $this->vocTracker->update([
    //         'status' => 1
    //     ]);

    //     $agent = collect($this->agents)
    //         ->firstWhere('emp_id', $this->selectedAgent);

    //     // log
    //     ProdcutReviewConversation::create([
    //         'ticket_id' => $this->vocTracker->id,
    //         'message_type' => 'SYSTEM',
    //         'sender_type' => getAuthRole() ?? 'SYSTEM',
    //         'sender_id' => Auth::id(),
    //         'sender_name' => 'System',
    //         'message' => "Ticket assigned to {$agent->name}",
    //     ]);

    //     $this->vocTracker->load('assignedUsers', 'conversationsReview');

    //     $this->js("toastr.success('Ticket assigned successfully')");
    //     $this->dispatch('closeAssignModal');
    // }
    public function assignAgent()
    {
        if (!$this->selectedAgent) return;

        DB::beginTransaction();

        try {

            // insert into pivot
            TicketAssignment::firstOrCreate([
                'ticket_id' => $this->vocTracker->id,
                'user_id' => $this->selectedAgent
            ]);

            // update status
            $this->vocTracker->update([
                'status' => 1
            ]);

            $agent = collect($this->agents)
                ->firstWhere('emp_id', $this->selectedAgent);

            // log
            VocTicketConversation::create([
                'ticket_id' => $this->vocTracker->id,
                'message_type' => 'SYSTEM',
                'sender_type' => getAuthRole() ?? 'SYSTEM',
                'sender_id' => Auth::id(),
                'sender_name' => 'System',
                'message' => "Ticket assigned to {$agent->name}",
            ]);

            $category = DB::table('master_categories')
                ->where('name', $this->vocTracker->category)
                ->first();

            if ($category) {

                $rules = ActionPlanningRule::where('status', 1)
                    ->whereRaw("FIND_IN_SET(?, category_id)", [$category->id])
                    ->get();

                foreach ($rules as $rule) {

                    $config = $rule->config;

                    if (!$config || empty($config['notifications'])) continue;

                    $notifications = $config['notifications'];


                    if (!empty($notifications['support_initiation'])) {

                        $templateId = $notifications['support_initiation_template'] ?? null;

                        if ($templateId && $agent) {
                            $template = AlertTemplate::find($templateId);

                            if ($template) {
                                if (!empty($agent->email)) {
                                    $this->sendEmail(
                                        $agent->email,
                                        $template,
                                        $this->vocTracker,
                                        [
                                            '[Name]' => $agent->name,
                                            '[AssignedBy]' => Auth::user()->name
                                        ]
                                    );
                                }
                            }
                        }
                    }

                    if (!empty($notifications['customer_initiation'])) {

                        $templateId = $notifications['customer_initiation_template'] ?? null;

                        if ($templateId && $this->vocTracker->customer) {
                            $template = AlertTemplate::find($templateId);

                            if ($template) {
                                if (!empty($agent->email)) {
                                    $this->sendEmail(
                                        $this->vocTracker->customer->email,
                                        $template,
                                        $this->vocTracker,
                                        [
                                            '[Name]' => $this->vocTracker->customer->name
                                        ]
                                    );
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();

            $this->vocTracker->load('assignedUsers', 'conversationsReview');

            $this->js("toastr.success('Ticket assigned successfully')");
            $this->dispatch('closeAssignModal');
        } catch (\Exception $e) {

            DB::rollBack();

            $this->js("toastr.error('Failed to assign ticket')");
        }
    }
    // public function closeTicket()
    // {
    //     $user = Auth::user();

    //     $this->vocTracker->update([
    //         'status' => 3
    //     ]);

    //     ProdcutReviewConversation::create([
    //         'ticket_id' => $this->vocTracker->id,
    //         'message_type' => 'SYSTEM',
    //         'sender_type' => getAuthRole() ?? 'SYSTEM',
    //         'sender_id' => $user->id,
    //         'sender_name' => $user->name,
    //         'message' => "Ticket has been closed by {$user->name}.",
    //     ]);

    //     $this->vocTracker->load('conversationsReview');

    //     $this->js("toastr.success('Ticket closed successfully')");
    // }
    public function closeTicket()
    {
        DB::beginTransaction();

        try {

            $user = Auth::user();

            // update status
            $this->vocTracker->update([
                'status' => 3
            ]);

            // log
            VocTicketConversation::create([
                'ticket_id' => $this->vocTracker->id,
                'message_type' => 'SYSTEM',
                'sender_type' => getAuthRole() ?? 'SYSTEM',
                'sender_id' => $user->id,
                'sender_name' => $user->name,
                'message' => "Ticket has been closed by {$user->name}.",
            ]);

            // =========================
            // ACTION RULE LOGIC
            // =========================

            $category = DB::table('master_categories')
                ->where('name', $this->vocTracker->category)
                ->first();

            if ($category) {
                $rules = ActionPlanningRule::where('status', 1)
                    ->whereRaw("FIND_IN_SET(?, category_id)", [$category->id])
                    ->get();

                foreach ($rules as $rule) {

                    $config = $rule->config;

                    if (!$config || empty($config['notifications'])) continue;

                    $notifications = $config['notifications'];
                    // SUPPORT MAIL
                    if (!empty($notifications['support_closure'])) {

                        $templateId = $notifications['support_closure_template'] ?? null;

                        if ($templateId) {

                            $template = AlertTemplate::find($templateId);
                            if ($template) {
                                $this->sendEmail(
                                    $user->email,
                                    $template,
                                    $this->vocTracker,
                                    [
                                        '[Name]' => $user->name,
                                        '[ClosedBy]' => $user->name,
                                        '[Status]' => 'Closed'
                                    ]
                                );
                            }
                        }
                    }

                    // CUSTOMER MAIL
                    if (!empty($notifications['customer_closure'])) {

                        $templateId = $notifications['customer_closure_template'] ?? null;

                        if ($templateId) {
                            $template = AlertTemplate::find($templateId);

                            if ($template && $this->vocTracker->customer) {
                                $this->sendEmail(
                                    $this->vocTracker->customer->email,
                                    $template,
                                    $this->vocTracker,
                                    [
                                        '[Name]' => $this->vocTracker->customer->name,
                                        '[Status]' => 'Closed'
                                    ]
                                );
                            }
                        }
                    }
                }
            }

            DB::commit();

            $this->vocTracker->load('conversationsReview');

            $this->js("toastr.success('Ticket closed successfully')");
        } catch (\Exception $e) {

            DB::rollBack();
            $this->js("toastr.error('Failed to close ticket or send email')");
        }
    }
    public function sendEmail($to, $template, $ticket, $variables = [])
    {
        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email');
        }

        $subject = $template->subject ?? 'Ticket Update';
        $body = $template->content ?? '';

        // default variables
        $defaultVars = [
            '[TicketID]' => $ticket->id,
            '[Category]' => $ticket->category ?? '-',
            '[Priority]' => $ticket->priority_level ?? '-',
            '[CustomerName]' => optional($ticket->customer)->name ?? 'User',
        ];

        // merge custom variables (override default if needed)
        $variables = array_merge($defaultVars, $variables);

        // replace all variables dynamically
        foreach ($variables as $key => $value) {
            $body = str_replace($key, $value, $body);
        }

        $body = trim($body);

        Mail::send([], [], function ($message) use ($to, $subject, $body) {
            $message->to($to)
                ->subject($subject)
                ->html($body);
        });
    }
    public function sendReply()
    {
        $this->validate([
            'replyMessage' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240'
        ]);

        $savedFiles = [];

        foreach ($this->attachments ?? [] as $file) {
            $savedFiles[] = $file->store('ticket_replies', 'public');
        }
        if ('admin' != strtolower(getAuthRole())) {
            $this->vocTracker->update([
                'status' => 2
            ]);
        }

        VocTicketConversation::create([
            'ticket_id' => $this->vocTracker->id,
            'message_type' => 'REPLY',
            'sender_type' => getAuthRole() ?? 'AGENT',
            'sender_id' => Auth::id(),
            'sender_name' => Auth::user()->name,
            'message' => $this->replyMessage,
            'attachment_path' => json_encode($savedFiles),
        ]);

        $this->replyMessage = '';

        $this->vocTracker->load('conversationsReview');

        $this->js("toastr.success('Reply sent successfully')");
        $this->dispatch('closeReplyModal');
    }

    public function removeAttachment($index)
    {
        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
    }

    public function render()
    {
        return view('livewire.ticket-overiew');
    }
}
