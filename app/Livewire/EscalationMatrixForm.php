<?php

namespace App\Livewire;

use App\Models\AlertTemplate;
use App\Models\EscalationCcRecipient;
use App\Models\EscalationLevel;
use App\Models\User;
use Livewire\Component;

class EscalationMatrixForm extends Component
{
    public $escalations = [];
    public $teamId;
    public $users;
    public $escId;
    public $alertTemplate = [];

    public function mount($teamId = null, $escId = null)
    {
        $this->teamId = $teamId;
        $this->escId = $escId;
        $this->alertTemplate = AlertTemplate::where('status', 1)->pluck('name', 'id')->toArray();

        $levels = EscalationLevel::with('ccRecipients')
            ->where('team_id', $teamId)
            ->where('id', $escId)
            ->orderBy('level_number')
            ->get();
        $this->users = User::pluck('name', 'id')
            ->toArray();
        if ($levels->count()) {
            foreach ($levels as $level) {

                $this->escalations[] = [
                    'id' => $level->id,
                    'tat' => $level->tat_hours,
                    'escalate_to' => $level->escalate_to,
                    'template' => $level->email_template,
                    'cc' => $level->ccRecipients->pluck('email')->toArray(),
                    'cc_input' => '',
                    'name' => $level->email_subject,
                    'status' => $level->status,
                    'level_number' => $level->level_number,
                ];
            }
        } else {
            $this->addEscalation();
        }
    }

    public function addEscalation()
    {
        $this->escalations[] = [
            'tat' => 24,
            'escalate_to' => '',
            'template' => '',
            'cc' => [],
            'cc_input' => '',
            'name' => '',
            'status' => true,
        ];
    }

    public function removeEscalation($index)
    {
        unset($this->escalations[$index]);
        $this->escalations = array_values($this->escalations);
    }

    public function addCc($i)
    {
        $input = trim($this->escalations[$i]['cc_input']);

        if (!$input) {
            return;
        }

        $emails = array_map('trim', explode(',', $input));

        foreach ($emails as $email) {
            if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                if (!in_array($email, $this->escalations[$i]['cc'])) {
                    $this->escalations[$i]['cc'][] = $email;
                }
            }
        }

        $this->escalations[$i]['cc_input'] = '';
    }

    public function removeCc($i, $ccIndex)
    {
        unset($this->escalations[$i]['cc'][$ccIndex]);
        $this->escalations[$i]['cc'] = array_values($this->escalations[$i]['cc']);
    }
    public function save()
    {
        $this->validate([
            'escalations.*.tat' => 'required|integer|min:1',
            'escalations.*.escalate_to' => 'required|string',
        ]);
        $maxLevel = EscalationLevel::where('team_id', $this->teamId)->max('level_number') ?? 0;

        foreach ($this->escalations as $index => $esc) {
            $ccEmails = $esc['cc'];

            if (!empty($esc['cc_input'])) {
                $extra = array_map('trim', explode(',', $esc['cc_input']));
                $ccEmails = array_merge($ccEmails, $extra);
            }
            $levelNumber = $esc['level_number'] ?? ($maxLevel + $index + 1);

            $level = EscalationLevel::updateOrCreate(
                [
                    'team_id' => $this->teamId,
                    'level_number' => $levelNumber
                ],
                [
                    'tat_hours' => $esc['tat'],
                    'escalate_to' => $esc['escalate_to'],
                    'email_template' => $esc['template'],
                    'email_subject' => $esc['name'],
                    'status' => $esc['status'] ?? true
                ]
            );

            EscalationCcRecipient::where('escalation_level_id', $level->id)->delete();

            foreach ($ccEmails as $email) {

                if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                    EscalationCcRecipient::create([
                        'escalation_level_id' => $level->id,
                        'email' => $email
                    ]);
                }
            }
        }

        session()->flash('success', 'Escalation saved successfully');
    }

    public function render()
    {
        return view('livewire.escalation-matrix-form');
    }
}
