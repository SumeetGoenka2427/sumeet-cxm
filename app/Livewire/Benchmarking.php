<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\Benchmark;
use App\Models\BenchmarkParameter;
use App\Models\BenchmarkCompany;
use App\Models\BenchmarkCompanyUrl;

class Benchmarking extends Component
{
    public $clientId = 0;
    public $isShowBenchmarkDashboard = 0;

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

    public $benchmarks = [];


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

        DB::beginTransaction();

        try {

            // Insert Benchmark
            $benchmark = Benchmark::create([
                'client_id' => $this->clientId,
                'main_company_name' => $this->mainCompany['name'],
            ]);

            // Insert Parameters
            foreach ($this->mainCompany['parameters'] as $param) {
                BenchmarkParameter::create([
                    'benchmark_id' => $benchmark->id,
                    'parameter_name' => $param,
                ]);
            }

            // Insert Companies + URLs
            foreach ($this->compareCompanies as $company) {

                $benchmarkCompany = BenchmarkCompany::create([
                    'benchmark_id' => $benchmark->id,
                    'company_name' => $company['name'],
                ]);

                foreach ($company['urls'] as $url) {
                    BenchmarkCompanyUrl::create([
                        'benchmark_company_id' => $benchmarkCompany->id,
                        'url' => $url,
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', 'Benchmark configuration saved successfully!');
            $this->resetForm();
        } catch (\Exception $e) {

            DB::rollBack();

            session()->flash('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->mainCompany = [
            'name' => '',
            'parameters' => ['']
        ];

        $this->compareCompanies = [
            [
                'name' => '',
                'urls' => ['']
            ]
        ];
    }

    public function showCreateDashboard()
    {
        $this->isShowBenchmarkDashboard = 0;
    }

    public function showBenchmarkDashboard()
    {
        $this->isShowBenchmarkDashboard = 1;
    }

    public function getBenchmarkData()
    {
        $this->benchmarks = Benchmark::with(['parameters', 'companies.urls'])
            ->where('client_id', $this->clientId)
            ->latest()
            ->get();
    }

    public function render()
    {
        $this->getBenchmarkData();
        return view('livewire.benchmarking');
    }
}
