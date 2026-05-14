<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\EscalationLevel;
use App\Models\Survey;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamHierarchyMember;
use App\Models\TeamModerator;
use App\Models\MasterCategory;
use App\Models\UserRole;
use App\Models\VocAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SubCategory extends Component
{
    public $category_id = null;
    public $category_name = '';
    public $subCategoryData = [];
    public $modal_title = 'Add Sub Category';
    public $sub_category_name = '';
    public $keywords = '';
    public $edit_id = null;

    public function mount($categoryId = null)
    {
        $this->category_id = $categoryId;
        $this->category_name = MasterCategory::where('id', $this->category_id)->value('name');
    }

    public function render()
    {
        $this->getSubCagtegoryData($this->category_id);
        return view('livewire.sub-category');
    }

    public function getSubCagtegoryData($categoryId)
    {
        $this->subCategoryData = DB::table('model_categories')->where('parent_id', $categoryId)->get();
    }

    public function saveCategory()
    {
        $this->validate(['sub_category_name' => 'required|max:255']);
        if ($this->edit_id) {
            DB::table('model_categories')->where('id', $this->edit_id)->update([
                'name' => $this->sub_category_name,
                'keywords' => $this->keywords,
                'updated_at' => now(),
            ]);
            $this->js("toastr.success('Sub Category updated successfully.')");
        } else {
            DB::table('model_categories')->insert([
                'name' => $this->sub_category_name,
                'parent_id' => $this->category_id,
                'keywords' => $this->keywords,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->js("toastr.success('Sub Category created successfully.')");
        }
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function editCategory($id)
    {
        $category = DB::table('model_categories')->find($id);
        $this->edit_id = $category->id;
        $this->sub_category_name = $category->name;
        $this->modal_title = 'Edit Sub Category';
        $this->dispatch('open-modal');
    }

    public function resetForm()
    {
        $this->reset(['sub_category_name', 'edit_id']);
        $this->modal_title = 'Add Sub Category';
    }

    public function toggleStatus($id)
    {
        $category = DB::table('model_categories')->where('id', $id)->first();
        if (!$category) {
            return;
        }
        DB::table('model_categories')->where('id', $id)->update([
            'is_active' => !$category->is_active,
            'updated_at' => now()
        ]);
        $this->js("toastr.success('Status updated successfully.')");
        $this->getSubCagtegoryData($this->category_id);
    }
}
