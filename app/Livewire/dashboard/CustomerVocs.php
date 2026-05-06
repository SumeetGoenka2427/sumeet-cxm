<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class CustomerVocs extends Component
{
    public $customerVocs;
    public $sort = 'ASC';
    public $category;
    public $selectedCategory = null;
    public $selectedSubCategory = null;
    public $campaignId = null;
    public $showModal = false;
    public $actionType = 'task';


    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
    }

    public function render()
    {
        $this->getThemesProperty();
        $this->customerVocs = DB::table('voc_alerts')->join('customers', 'voc_alerts.cust_id', '=', 'customers.id')->where('voc_alerts.status', 1)->when($this->selectedCategory, function ($q) {
            $q->where('voc_alerts.category', $this->selectedCategory);
        })->when($this->selectedSubCategory, function ($q) {
            $q->where('voc_alerts.sub_category', $this->selectedSubCategory);
        })->orderBY('voc_alerts.id', $this->sort)->get();

        return view('livewire.dashboard.customer-vocs');
    }

    public function sortChanged($value)
    {
        $this->sort = $value;
    }

    public function getThemesProperty()
    {
        $this->category =  DB::table('voc_alerts')->select(
            'category',
            'sub_category',
            DB::raw('COUNT(*) as total')
        )->where('status', 1)->groupBy('category', 'sub_category')->orderBy('category')->get()->groupBy('category');
    }

    public function filterBy($category)
    {
        $this->selectedCategory = $category;
        // $this->selectedSubCategory = $subCategory;
    }

    public function openModal() {
        $this->showModal = true;
    }

    public function closeModal() {
        $this->showModal = false;
    }

    public function setAction($type) {
        $this->actionType = $type;
    }
}
