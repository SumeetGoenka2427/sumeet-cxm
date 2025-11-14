<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Category;
use Carbon\Carbon;

class SurveyTemplateCategory extends Component
{
    public $name, $categoryId, $parent_id = null;
    public $isEdit = false;
    public $categories;
    public $surveyId;
    public $expandedCategories = [];

    protected $rules = [
        'parent_id' => 'nullable|integer',
        // 'name' => 'required|string|max:255',
    ];

    public function mount()
    {
        $this->loadCategory();
    }

    public function loadCategory()
    {
        // Load all categories with their children relationship
        $this->categories = Category::with('children')
            ->whereNull('deleted_at')
            ->latest()
            ->get();
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $category = Category::find($this->categoryId);
            $category->update([
                'name' => $this->name,
                'parent_id' => $this->parent_id,
            ]);
        } else {
            Category::create([
                'name' => $this->name,
                'parent_id' => $this->parent_id,
            ]);
        }

        $this->loadCategory();
        $this->resetInput();
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->parent_id = $category->parent_id;
        $this->isEdit = true;
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['deleted_at' => Carbon::now()]);
        $this->loadCategory();
        $this->resetInput();
    }

    public function resetInput()
    {
        $this->name = '';
        $this->categoryId = null;
        $this->parent_id = null;
        $this->isEdit = false;
    }

    public function toggleSubcategories($categoryId)
    {
        if (in_array($categoryId, $this->expandedCategories)) {
            $this->expandedCategories = array_diff($this->expandedCategories, [$categoryId]);
        } else {
            $this->expandedCategories[] = $categoryId;
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-template-category');
    }
}
