<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Benchmarking extends Component
{
    public $clientId = 0;

    public $mainCompany = [
        'name' => '',
        'parameters' => ['']
    ];

    public $compareCompanies = [
        [
            'name' => '',
            'urls' => ['']
        ]
    ];

    public function mount()
    {
        $this->clientId = Auth::id();
    }

    // Main Company Parameter Add/Remove
    public function addParameter()
    {
        $this->mainCompany['parameters'][] = '';
    }

    public function removeParameter($index)
    {
        if (count($this->mainCompany['parameters']) > 1) {
            unset($this->mainCompany['parameters'][$index]);
            $this->mainCompany['parameters'] = array_values($this->mainCompany['parameters']);
        }
    }

    // Compare Company Add/Remove
    public function addCompany()
    {
        $this->compareCompanies[] = [
            'name' => '',
            'urls' => ['']
        ];
    }

    public function removeCompany($index)
    {
        if (count($this->compareCompanies) > 1) {
            unset($this->compareCompanies[$index]);
            $this->compareCompanies = array_values($this->compareCompanies);
        }
    }

    // Company URL Add/Remove
    public function addCompanyUrl($companyIndex)
    {
        $this->compareCompanies[$companyIndex]['urls'][] = '';
    }

    public function removeCompanyUrl($companyIndex, $urlIndex)
    {
        if (count($this->compareCompanies[$companyIndex]['urls']) > 1) {
            unset($this->compareCompanies[$companyIndex]['urls'][$urlIndex]);
            $this->compareCompanies[$companyIndex]['urls'] = array_values($this->compareCompanies[$companyIndex]['urls']);
        }
    }

    public function saveBenchmark()
    {
        $this->validate([
            'mainCompany.name' => 'required|string|max:255',
            'mainCompany.parameters' => 'required|array|min:1',
            'mainCompany.parameters.*' => 'required|string|max:255',

            'compareCompanies' => 'required|array|min:1',
            'compareCompanies.*.name' => 'required|string|max:255',
            'compareCompanies.*.urls' => 'required|array|min:1',
            'compareCompanies.*.urls.*' => 'required|url',
        ]);

        // Here you can save into DB later
        // For now just success message
        session()->flash('success', 'Benchmark configuration saved successfully!');
    }

    public function render()
    {
        return view('livewire.benchmarking');
    }
}
