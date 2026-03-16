<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ActionPlanningRule;
use App\Models\Category;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;

class ActionPlanning extends Component
{
    public $survey_id;
    public $status = true;
    public $category_id;
    public $actionPlanningId;

    public $rule_type = 'priority';
    public $priority = null;

    public $incident_count = 3;
    public $grouping;
    public $period;
    public $group_by_agent = false;

    public $reply_only = 0;
    public $auto_close = false;

    public $notifications = [
        'support_event' => '',
        'customer_event' => '',
        'customer_auto_reply' => false,
    ];
    // Survey types from config constant & categories for dropdown
    public $surveys = [];
    public $categories  = [];

    // Success / error feedback
    public $successMessage = '';
    public $errorMessage   = '';

    // Toggle state for notification sections
    public $supportTeamEnabled = false;
    public $customerNotifyEnabled = false;
    public $customerAutoReplyEnabled = false;

    public function mount($id = null)
    {
        $this->categories = Category::select('id', 'name')->get();

        if ($id) {
            $this->actionPlanningId = $id;
            $this->loadExistingRule();
        }
    }

    public function loadSurvey()
    {
        $this->surveys = Survey::where('category_id', $this->category_id)
            ->where('client_id', Auth::id())->where('is_published', '1')
            ->pluck('name', 'id')
            ->toArray();
    }

    protected function loadExistingRule(): void
    {
        if (!$this->actionPlanningId) {
            return;
        }

        $rule = ActionPlanningRule::find($this->actionPlanningId);

        if (!$rule) {
            return;
        }

        // Set category first
        $this->category_id = $rule->category_id;

        // Load surveys for that category so the survey dropdown is populated
        $this->loadSurvey();

        // Now set survey_id (it exists in the loaded surveys list)
        $this->survey_id = $rule->survey_id;

        $this->status    = $rule->status;
        $this->rule_type = $rule->rule_type;

        $config = $rule->config ?? [];

        $this->priority       = $config['priority'] ?? null;
        $this->incident_count = $config['incident_count'] ?? 3;
        $this->group_by_agent = $config['group_by_agent'] ?? false;
        $this->grouping       = $config['grouping'] ?? '';
        $this->period         = $config['period'] ?? '';
        $this->reply_only     = $config['reply_only'] ?? 0;
        $this->auto_close     = $config['auto_close'] ?? false;

        $this->notifications = $config['notifications'] ?? [
            'support_event'      => '',
            'customer_event'     => '',
            'customer_auto_reply' => false,
        ];
    }
    /**
     * Reload rule whenever survey type or category changes.
     */
    public function updatedSurveyType(): void
    {
        $this->loadExistingRule();
    }

    public function updatedCategoryId(): void
    {
        $this->loadExistingRule();
    }
    public function updatedReplyOnly(): void
    {
        $this->notifications = [
            'support_event'       => '',
            'customer_event'      => '',
            'customer_auto_reply' => false,
        ];
        $this->auto_close = false;
    }
    /**
     * When rule_type changes, reset sub-fields.
     */
    public function updatedRuleType(): void
    {
        $this->priority       = null;
        $this->incident_count = 3;
        $this->grouping       = '';  // ← add
        $this->period         = '';  // ← add
    }

    /**
     * When action changes, reset notifications.
     */
    public function updatedAction(): void
    {
        $this->notifications = [
            'support_event'       => '',
            'customer_event'      => '',
            'customer_auto_reply' => false,
        ];
    }

    /**
     * Sync individual notification checkboxes with parent toggles.
     */
    public function updatedSupportTeamEnabled($value): void
    {
        if (!$value) {
            $this->notifications['support_initiation'] = false;
            $this->notifications['support_closure']    = false;
        }
    }

    public function updatedCustomerNotifyEnabled($value): void
    {
        if (!$value) {
            $this->notifications['customer_initiation'] = false;
            $this->notifications['customer_closure']    = false;
        }
    }

    public function updatedCustomerAutoReplyEnabled($value): void
    {
        $this->notifications['customer_auto_reply'] = $value;
    }

    /**
     * Validation rules.
     */
    protected function rules(): array
    {

        $rules = [
            'survey_id' => 'required|exists:surveys,id',
            'category_id' => 'required|integer',
            'rule_type'   => 'required|in:priority,incident_count',
        ];

        if ($this->rule_type === 'priority') {
            $rules['priority'] = 'required|in:High,Medium,Low';
        }

        if ($this->rule_type === 'incident_count') {
            $rules['incident_count'] = 'required|integer|min:1|max:1000';
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'survey_id.required' => 'Please select a survey.',
            'survey_id.in'       => 'The selected survey type is invalid.',
            'category_id.required' => 'Please select a category.',
            'priority.required'    => 'Please select a priority level.',
        ];
    }

    public function save(): void
    {
        $this->successMessage = '';
        $this->errorMessage   = '';
        $this->validate();

        $isUpdate = ActionPlanningRule::where('survey_id', $this->survey_id)
            ->where('category_id', $this->category_id)
            ->exists();

        $config = [
            'priority'       => $this->rule_type === 'priority' ? $this->priority : null,
            'incident_count' => $this->rule_type === 'incident_count' ? $this->incident_count : null,
            'group_by_agent' => $this->group_by_agent,
            'grouping'       => $this->grouping,   // ← add
            'period'         => $this->period,     // ← add
            'reply_only'     => $this->reply_only,
            'auto_close'     => $this->auto_close,
            'notifications'  => $this->notifications,
        ];

        ActionPlanningRule::updateOrCreate(
            [
                'survey_id'   => $this->survey_id,
                'category_id' => $this->category_id,
            ],
            [
                'rule_type'  => $this->rule_type,
                'config'     => $config,
                'status'     => $this->status ? 1 : 0,
                'created_by' => Auth::id(),
            ]
        );

        $message = $isUpdate
            ? 'Action planning rule updated successfully.'
            : 'Action planning rule saved successfully.';

        $this->js("toastr.success('{$message}')");
    }

    public function render()
    {
        return view('livewire.action-planning');
    }
}
