<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class TemplateBrowser extends Component
{
    public $categories = [];
    public $selectedCategory = null;
    public $selectedSubcategory = null;
    public $subcategories = [];
    public $surveys = [];

    public function mount()
    {
        $this->categories = [
            'Customer Feedback' => [
                'Product Feedback' => ['New Product Launch', 'Customer Satisfaction', 'Feature Request', 'Usability Test'],
                'Service Feedback' => ['Support Experience', 'After-Sales Feedback', 'Repair Satisfaction'],
                'Website Experience' => ['Homepage Experience', 'Checkout Process', 'Overall Website Usability'],
                'Net Promoter Score' => ['NPS - Post Purchase', 'NPS - Free Trial'],
            ],
            'Employee Insights' => [
                'Engagement' => ['Workplace Satisfaction', 'Motivation Check', 'Team Culture'],
                'Exit Interviews' => ['Employee Exit Form', 'Resignation Insights', 'Feedback on Management'],
                'Recruitment' => ['Candidate Experience', 'Interview Feedback'],
                'Training' => ['Training Feedback', 'Skill Gap Assessment'],
            ],
            'Education & Training' => [
                'Course Feedback' => ['Post-Course Evaluation', 'Trainer Performance', 'Learning Experience'],
                'Student Engagement' => ['Class Participation', 'Online Course Usability'],
                'Institution Feedback' => ['Campus Facilities', 'Student Support', 'Faculty Feedback'],
                'Admissions' => ['Application Experience', 'Admission Process Feedback'],
            ],
            'Event Management' => [
                'Pre-Event Planning' => ['Event Expectations', 'Attendee Preferences'],
                'Post-Event Feedback' => ['Event Satisfaction', 'Speaker Ratings', 'Venue Feedback'],
                'Sponsorship' => ['Sponsor Experience', 'ROI Feedback'],
                'Volunteer Feedback' => ['Volunteer Satisfaction', 'Volunteer Onboarding'],
            ],
            'Market Research' => [
                'Brand Awareness' => ['Brand Recall', 'Market Positioning', 'Competitor Comparison'],
                'Product Research' => ['Concept Testing', 'Prototype Feedback', 'Pricing Study'],
                'Advertising Effectiveness' => ['Ad Recall', 'Campaign Impact', 'Audience Sentiment'],
                'Segmentation' => ['Audience Profiling', 'Customer Personas'],
            ],
        ];
    }

    public function selectCategory($category)
    {
        $this->selectedCategory = $category;
        $this->selectedSubcategory = null;
        $this->subcategories = array_keys($this->categories[$category]);
        $this->surveys = [];

        $this->dispatch('$refresh');
    }

    public function selectSubcategory($subcategory)
    {
        $this->selectedSubcategory = $subcategory;
        $this->surveys = $this->categories[$this->selectedCategory][$subcategory] ?? [];

        $this->dispatch('$refresh');
    }

    public function render()
    {
        return view('livewire.survey.template-browser');
    }
}
