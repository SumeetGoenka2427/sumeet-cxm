<?php

namespace App\Livewire;

use App\Models\EscalationLevel;
use App\Models\EscalationCcRecipient;
use App\Models\Survey;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamHierarchyMember;
use App\Models\TeamModerator;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class TeamSupport extends Component
{
    use WithPagination;

    public function render()
    {
        $teams = Team::with(['survey', 'members', 'escalationLevels'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.team-support', [
            'teams' => $teams
        ]);
    }
}
