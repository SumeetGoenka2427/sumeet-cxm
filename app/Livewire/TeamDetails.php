<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\EscalationLevel;
use App\Models\Survey;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamHierarchyMember;
use App\Models\TeamModerator;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class TeamDetails extends Component
{
    public $team_id = null;
    public $team_name = '';
    public $survey = '';
    public $category = '';
    public $status = true;

    public $surveys = [];
    public $categories = [];
    public $users = [];
    public $escalations = [];
    public $members = [];

    public $moderatorHierarchy = '';
    public $autoModerator = null;

    public $isEditing = false;
    public $category_id;
    public $editingTeamId = null;
    public $roles = [];

    public $moderatorOptions = [
        'Level 3 - Senior Manager',
        'Level 4 - Director',
        'Level 5 - VP of Support',
    ];

    public function mount($teamId = null)
    {
        $this->categories = Category::select('id', 'name')->get();

        $this->roles =  UserRole::pluck('role', 'id')->toArray();
        $this->users = [];
        $this->team_id = $teamId;
        $this->addMember();
        if ($teamId) {
            $this->edit($teamId);
        }
    }
    public function loadSurvey()
    {
        $this->surveys = Survey::where('category_id', $this->category_id)
            ->where('client_id', Auth::id())->where('is_published', '1')
            ->pluck('name', 'id')
            ->toArray();
    }
    public function updated($property, $value)
    {
        if (str_contains($property, 'members') && str_contains($property, 'role_id')) {

            $parts = explode('.', $property);
            $index = $parts[1];
            if ($value) {
                $this->users[$index] = User::where('role', $value)
                    ->pluck('name', 'id')
                    ->toArray();
            }
        }
    }
    public function updatedSurvey($value)
    {
        $this->categories = [];
        $this->category = '';
    }

    public function updatedModeratorHierarchy($value)
    {
        if ($value) {
            $this->autoModerator = $this->getModeratorFromHierarchy($value);
        } else {
            $this->autoModerator = null;
        }
    }

    private function getModeratorFromHierarchy($level)
    {
        switch ($level) {
            case 'Level 3 - Senior Manager':
                return ['name' => 'John Director', 'initials' => 'JD'];
            case 'Level 4 - Director':
                return ['name' => 'Sarah Executive', 'initials' => 'SE'];
            case 'Level 5 - VP of Support':
                return ['name' => 'Michael VP', 'initials' => 'MV'];
        }

        return null;
    }

    public function addMember()
    {
        $this->members[] = [
            'role_id'   => '',
            'user_id'   => '',
            'moderator' => false  // false for checkbox default
        ];
    }

    public function removeMember($index)
    {
        unset($this->members[$index]);
        $this->members = array_values($this->members);
    }

    public function save()
    {
        $this->validate([
            'team_name' => 'required|string|max:255',
            'survey' => 'required|exists:surveys,id',
        ]);

        DB::transaction(function () {

            if ($this->isEditing) {

                $team = Team::findOrFail($this->editingTeamId);

                $team->update([
                    'team_name' => $this->team_name,
                    'survey_id' => $this->survey,
                    'category' => $this->category,
                    'status' => $this->status
                ]);

                $team->members()->delete();
            } else {

                $team = Team::create([
                    'team_name' => $this->team_name,
                    'survey_id' => $this->survey,
                    'category' => $this->category,
                    'status' => $this->status
                ]);
            }

            foreach ($this->members as $member) {
                if (!empty($member['user_id'])) {
                    TeamMember::create([
                        'team_id' => $team->id,
                        'user_id' => $member['user_id'],
                        'is_moderator' => $member['moderator'] ?? false  // add this
                    ]);
                }
            }
            if ($this->moderatorHierarchy) {

                TeamModerator::create([
                    'team_id' => $team->id,
                    'hierarchy_level' => $this->moderatorHierarchy,
                    'user_id' => User::first()?->id
                ]);
            }
        });
        $message =  $this->isEditing
            ? 'Team updated successfully'
            : 'Team created successfully';

        $this->js("toastr.success('{$message}')");
    }
    public function edit($teamId)
    {
        $team = Team::with(['members.user', 'moderators'])->findOrFail($teamId);

        $this->isEditing = true;
        $this->editingTeamId = $team->id;

        $this->team_name = $team->team_name;
        $this->survey = $team->survey_id;
        $this->category = $team->category;
        $this->status = $team->status;

        $this->members = [];

        foreach ($team->members as $index => $member) {
            $roleId = $member->user->role ?? null;
            $this->members[] = [
                'role_id'  => $roleId,
                'user_id'  => $member->user_id,
                'moderator' => (bool) $member->is_moderator  // cast to bool
            ];

            if ($roleId) {
                $this->users[$index] = User::where('role', $roleId)
                    ->pluck('name', 'id')
                    ->toArray();
            }
        }

        if (empty($this->members)) {
            $this->members[] = [
                'role_id'   => '',
                'user_id'   => '',
                'moderator' => false  // add this
            ];
        }
        if ($team->moderators->count()) {

            $moderator = $team->moderators->first();

            $this->moderatorHierarchy = $moderator->hierarchy_level;

            $this->autoModerator = $this->getModeratorFromHierarchy($moderator->hierarchy_level);
        }
    }

    public function cancelEdit()
    {
        return redirect()->route('teams');
    }

    public function render()
    {
        $escalationList = EscalationLevel::query()
            ->when($this->team_id, function ($query) {
                $query->where('team_id', $this->team_id);
            })
            ->when(!$this->team_id, function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->with('team', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.team-details', [
            'escalationList' => $escalationList
        ]);
    }
}
