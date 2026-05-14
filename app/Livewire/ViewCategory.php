<?php

namespace App\Livewire;

use App\Models\EscalationLevel;
use App\Models\EscalationCcRecipient;
use App\Models\Survey;
use App\Models\MasterCategory;
use App\Models\TeamMember;
use App\Models\TeamHierarchyMember;
use App\Models\TeamModerator;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ViewCategory extends Component
{
    use WithPagination;
    public $category_name;
    public $categoryNameModel = null;
    public $edit_id = null;
    public $is_active = 1;
    public $modal_title = 'Add Category';
    public $categoryId;
    public function openSubCategoryModal($id)
    {
        $this->categoryId = $id;
        $categories = MasterCategory::find($id);
        $this->categoryNameModel = $categories->name;
        $this->dispatch('open-sub-category-modal');
    }
    public function render()
    {
        $categories = MasterCategory::orderBy('created_at', 'desc')->get();
        return view('livewire.view-category', ['categories' => $categories]);
    }

    public function editCategory($id)
    {
        $category = MasterCategory::find($id);
        if (!$category) {
            return;
        }
        $this->edit_id = $category->id;
        $this->category_name = $category->name;
        $this->is_active = $category->is_active;
        $this->modal_title = 'Edit Category';
        $this->dispatch('open-modal');
    }

    public function saveCategory()
    {
        $this->validate(['category_name' => 'required|string|max:255']);
        MasterCategory::updateOrCreate(
            ['id' => $this->edit_id],
            ['name' => $this->category_name, 'is_active' => $this->is_active]
        );
        $message = $this->edit_id ? 'Category updated successfully.' : 'Category created successfully.';
        $this->js("toastr.success('$message')");
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function toggleStatus($id)
    {
        $category = MasterCategory::find($id);
        if (!$category) {
            return;
        }
        $category->update(['is_active' => !$category->is_active]);
        $this->js("toastr.success('Status updated successfully.')");
    }

    public function resetForm()
    {
        $this->reset(['edit_id', 'category_name']);
        $this->is_active = 1;
        $this->modal_title = 'Add Category';
    }
}
