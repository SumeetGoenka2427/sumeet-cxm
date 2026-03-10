<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ActionPlanningRule;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ActionPlanning extends Component
{
    public $survey_type;
    public $category_id;
    public $actionPlanningId;

    public $rule_type = 'priority';
    public $priority = null;

    public $incident_count = 3;

    public $grouping = [];

    public $action = 'reply';

    public $notifications = [
        'customer_auto_reply'  => false,
        'support_initiation'   => false,
        'support_closure'      => false,
        'customer_initiation'  => false,
        'customer_closure'     => false,
    ];

    // Survey types from config constant & categories for dropdown
    public $surveyTypes = [];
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
        $this->surveyTypes = config('constants.SURVEY_TYPE', []);
        $this->categories  = Category::select('id', 'name')->get();

        if ($id) {
            // $id here is a survey_type key e.g. 'CSAT'
            $this->actionPlanningId = $id;
            $this->loadExistingRule();
        }
    }

    /**
     * Load existing rule for the given survey_type + category_id (if any).
     */
    protected function loadExistingRule(): void
    {
        if (!$this->actionPlanningId) {
            return;
        }

        $rule = ActionPlanningRule::latest()->first($this->actionPlanningId);

        if (!$rule) {
            return;
        }

        $this->rule_type = $rule->rule_type;
        $config          = $rule->config ?? [];

        $this->priority       = $config['priority']       ?? null;
        $this->incident_count = $config['incident_count'] ?? 3;
        $this->grouping       = $config['grouping']       ?? [];
        $this->action         = $config['action']         ?? 'reply';

        $savedNotifications   = $config['notifications']  ?? [];
        foreach ($this->notifications as $key => $_) {
            $this->notifications[$key] = $savedNotifications[$key] ?? false;
        }

        // Restore toggle states
        $this->customerAutoReplyEnabled  = $this->notifications['customer_auto_reply'];
        $this->supportTeamEnabled        = $this->notifications['support_initiation'] || $this->notifications['support_closure'];
        $this->customerNotifyEnabled     = $this->notifications['customer_initiation'] || $this->notifications['customer_closure'];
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

    /**
     * When rule_type changes, reset sub-fields.
     */
    public function updatedRuleType(): void
    {
        $this->priority       = null;
        $this->incident_count = 3;
    }

    /**
     * When action changes, reset notifications.
     */
    public function updatedAction(): void
    {
        $this->notifications = [
            'customer_auto_reply'  => false,
            'support_initiation'   => false,
            'support_closure'      => false,
            'customer_initiation'  => false,
            'customer_closure'     => false,
        ];
        $this->supportTeamEnabled       = false;
        $this->customerNotifyEnabled    = false;
        $this->customerAutoReplyEnabled = false;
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
        $validKeys = implode(',', array_keys(config('constants.SURVEY_TYPE', [])));

        $rules = [
            'survey_type' => 'required|in:' . $validKeys,
            'category_id' => 'required|integer',
            'rule_type'   => 'required|in:priority,incident_count',
            'action'      => 'required|in:reply,ticket',
        ];

        if ($this->rule_type === 'priority') {
            $rules['priority'] = 'required|in:high,medium,low';
        }

        if ($this->rule_type === 'incident_count') {
            $rules['incident_count'] = 'required|integer|min:1|max:1000';
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'survey_type.required' => 'Please select a survey type.',
            'survey_type.in'       => 'The selected survey type is invalid.',
            'category_id.required' => 'Please select a category.',
            'priority.required'    => 'Please select a priority level.',
        ];
    }

    public function save(): void
    {
        $this->successMessage = '';
        $this->errorMessage   = '';

        $this->validate();

        $config = [
            'priority'       => $this->rule_type === 'priority'       ? $this->priority       : null,
            'incident_count' => $this->rule_type === 'incident_count' ? $this->incident_count : null,
            'grouping'       => $this->grouping,
            'action'         => $this->action,
            'notifications'  => $this->notifications,
        ];

        ActionPlanningRule::updateOrCreate(
            [
                'survey_type' => $this->survey_type,
                'category_id' => $this->category_id,
            ],
            [
                'rule_type'  => $this->rule_type,
                'config'     => $config,
                'status'     => 1,
                'created_by' => Auth::id(),
            ]
        );

        $this->successMessage = 'Action planning rule saved successfully.';
    }

    public function render()
    {
        return view('livewire.action-planning');
    }
}
