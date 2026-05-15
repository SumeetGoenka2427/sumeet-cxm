<?php

namespace App\Livewire;


use App\Models\MasterCategory;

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
        $this->validate([
            'sub_category_name' => 'required|max:255',
            'keywords' => 'nullable|max:500'
        ]);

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
    }

    public function editCategory($id)
    {
        $category = DB::table('model_categories')->find($id);

        if ($category) {
            $this->edit_id = $category->id;
            $this->sub_category_name = $category->name;
            $this->keywords = $category->keywords ?? ''; // Fixed: Now populating keywords
            $this->modal_title = 'Edit Sub Category';
        }
    }

    public function resetForm()
    {
        $this->reset(['sub_category_name', 'keywords', 'edit_id']); // Fixed: Added keywords to reset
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
