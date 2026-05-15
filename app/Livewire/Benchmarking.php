<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\Benchmark;
use App\Models\BenchmarkParameter;
use App\Models\BenchmarkCompany;
use App\Models\BenchmarkCompanyUrl;
use App\Models\BenchmarkScrapData;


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

    public $benchmarkData;
    public $benchmarks = [];
    public $scrapDataGrouped;
    public $benchmarkSummary = [];
    public $companySummary = [];
    public $companyKeywordsSummary = [];
    public $companyNames = [];
    public $parameters = [];



    public function mount()
    {
        $this->clientId = Auth::id();
        $this->getBenchmarkData();
        $this->getScrapData();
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

    // public function getScrapData()
    // {
    //     $data = BenchmarkScrapData::with('benchmarkData')
    //         ->whereHas('benchmarkData', function ($q) {
    //             $q->where('client_id', $this->clientId);
    //         })
    //         ->latest()
    //         ->get();

    //     // unique companies and parameters
    //     $this->companyNames = $data->pluck('company_name')->unique()->values()->toArray();
    //     $this->parameters = $data->pluck('parameter')->unique()->values()->toArray();

    //     $summary = [];

    //     foreach ($this->parameters as $param) {
    //         foreach ($this->companyNames as $company) {

    //             $reviews = $data->where('parameter', $param)
    //                 ->where('company_name', $company);

    //             $total = $reviews->count();

    //             $positive = $reviews->where('sentiment', 'positive')->count();
    //             $neutral  = $reviews->where('sentiment', 'neutral')->count();
    //             $negative = $reviews->where('sentiment', 'negative')->count();

    //             $summary[$param][$company] = [
    //                 'total' => $total,
    //                 'positive' => $total ? round(($positive / $total) * 100) : 0,
    //                 'neutral'  => $total ? round(($neutral / $total) * 100) : 0,
    //                 'negative' => $total ? round(($negative / $total) * 100) : 0,
    //             ];
    //         }
    //     }

    //     $this->benchmarkSummary = $summary;
    //     // dd($this->benchmarkSummary);
    // }

    // public function getScrapData()
    // {
    //     $data = BenchmarkScrapData::with('benchmarkData')
    //         ->whereHas('benchmarkData', function ($q) {
    //             $q->where('client_id', $this->clientId);
    //         })
    //         ->latest()
    //         ->get();

    //     $this->companyNames = $data->pluck('company_name')->unique()->values()->toArray();
    //     $this->parameters = $data->pluck('parameter')->unique()->values()->toArray();

    //     $summary = [];

    //     foreach ($this->parameters as $param) {
    //         foreach ($this->companyNames as $company) {

    //             $reviews = $data->where('parameter', $param)
    //                 ->where('company_name', $company);

    //             $total = $reviews->count();

    //             $positive = $reviews->where('sentiment', 'positive')->count();
    //             $neutral  = $reviews->where('sentiment', 'neutral')->count();
    //             $negative = $reviews->where('sentiment', 'negative')->count();

    //             // ---------------- TOP KEYWORDS ----------------
    //             $keywordCounts = [];

    //             foreach ($reviews as $review) {
    //                 if (!empty($review->keywords)) {
    //                     $words = explode(',', $review->keywords);

    //                     foreach ($words as $word) {
    //                         $word = trim(strtolower($word));

    //                         if ($word != '') {
    //                             $keywordCounts[$word] = ($keywordCounts[$word] ?? 0) + 1;
    //                         }
    //                     }
    //                 }
    //             }

    //             arsort($keywordCounts);

    //             $topKeywords = array_slice($keywordCounts, 0, 5, true);

    //             $summary[$param][$company] = [
    //                 'total' => $total,

    //                 'positive_percent' => $total ? round(($positive / $total) * 100) : 0,
    //                 'neutral_percent'  => $total ? round(($neutral / $total) * 100) : 0,
    //                 'negative_percent' => $total ? round(($negative / $total) * 100) : 0,

    //                 'positive_count' => $positive,
    //                 'neutral_count'  => $neutral,
    //                 'negative_count' => $negative,

    //                 'top_keywords' => $topKeywords,
    //             ];
    //         }
    //     }

    //     $this->benchmarkSummary = $summary;
    // }


    // public function getScrapData()
    // {
    //     $data = BenchmarkScrapData::with('benchmarkData')
    //         ->whereHas('benchmarkData', function ($q) {
    //             $q->where('client_id', $this->clientId);
    //         })
    //         ->latest()
    //         ->get();

    //     // Get main company name
    //     $benchmark = Benchmark::where('client_id', $this->clientId)
    //         ->latest()
    //         ->first();

    //     $mainCompany = $benchmark?->main_company_name;

    //     // Get unique companies
    //     $companies = $data->pluck('company_name')->unique()->values()->toArray();

    //     // Reorder companies (main company first)
    //     $this->companyNames = collect($companies)
    //         ->sortBy(fn($c) => $c === $mainCompany ? 0 : 1)
    //         ->values()
    //         ->toArray();

    //     // Parameters
    //     $this->parameters = $data->pluck('parameter')->unique()->values()->toArray();

    //     $summary = [];

    //     foreach ($this->parameters as $param) {
    //         foreach ($this->companyNames as $company) {

    //             $reviews = $data->where('parameter', $param)
    //                 ->where('company_name', $company);

    //             $total = $reviews->count();

    //             $positive = $reviews->where('sentiment', 'positive')->count();
    //             $neutral  = $reviews->where('sentiment', 'neutral')->count();
    //             $negative = $reviews->where('sentiment', 'negative')->count();

    //             // ---------------- TOP KEYWORDS ----------------
    //             $keywordCounts = [];

    //             foreach ($reviews as $review) {
    //                 if (!empty($review->keywords)) {
    //                     $words = explode(',', $review->keywords);

    //                     foreach ($words as $word) {
    //                         $word = trim(strtolower($word));

    //                         if ($word !== '') {
    //                             $keywordCounts[$word] = ($keywordCounts[$word] ?? 0) + 1;
    //                         }
    //                     }
    //                 }
    //             }

    //             arsort($keywordCounts);

    //             $topKeywords = array_slice($keywordCounts, 0, 5, true);

    //             $positive_percent = $total ? ($positive / $total) * 100 : 0;
    //             $neutral_percent  = $total ? ($neutral / $total) * 100 : 0;
    //             $negative_percent = $total ? ($negative / $total) * 100 : 0;

    //             $summary[$param][$company] = [
    //                 'total' => $total,

    //                 'positive_percent' => round($positive_percent),
    //                 'neutral_percent'  => round($neutral_percent),
    //                 'negative_percent' => round($negative_percent),

    //                 'positive_count' => $positive,
    //                 'neutral_count'  => $neutral,
    //                 'negative_count' => $negative,

    //                 // (positive % - negative %) * 5
    //                 'sentiment_score' => $total
    //                     ? round((($positive_percent - $negative_percent) * 5), 2)
    //                     : 0,

    //                 'top_keywords' => $topKeywords,
    //             ];
    //         }
    //     }

    //     $this->benchmarkSummary = $summary;
    // }


    // public function getScrapData()
    // {
    //     $data = BenchmarkScrapData::with('benchmarkData')
    //         ->whereHas('benchmarkData', function ($q) {
    //             $q->where('client_id', $this->clientId);
    //         })
    //         ->latest()
    //         ->get();

    //     // Get main company name
    //     $benchmark = Benchmark::where('client_id', $this->clientId)
    //         ->latest()
    //         ->first();

    //     $mainCompany = $benchmark?->main_company_name;

    //     // Get unique companies
    //     $companies = $data->pluck('company_name')->unique()->values()->toArray();

    //     // Reorder companies (main first)
    //     $this->companyNames = collect($companies)
    //         ->sortBy(fn($c) => $c === $mainCompany ? 0 : 1)
    //         ->values()
    //         ->toArray();

    //     // Parameters
    //     $this->parameters = $data->pluck('parameter')->unique()->values()->toArray();

    //     $summary = [];
    //     $companySummary = [];
    //     $companyKeywordsSummary = [];

    //     foreach ($this->parameters as $param) {
    //         foreach ($this->companyNames as $company) {

    //             $reviews = $data->where('parameter', $param)
    //                 ->where('company_name', $company);

    //             $total = $reviews->count();

    //             $positive = $reviews->where('sentiment', 'positive')->count();
    //             $neutral  = $reviews->where('sentiment', 'neutral')->count();
    //             $negative = $reviews->where('sentiment', 'negative')->count();

    //             // ---------------- TOP KEYWORDS (PER PARAM + COMPANY) ----------------
    //             $keywordCounts = [];

    //             foreach ($reviews as $review) {
    //                 if (!empty($review->keywords)) {
    //                     $words = explode(',', $review->keywords);

    //                     foreach ($words as $word) {
    //                         $word = trim(strtolower($word));

    //                         if ($word !== '') {
    //                             $keywordCounts[$word] = ($keywordCounts[$word] ?? 0) + 1;
    //                         }
    //                     }
    //                 }

    //                 // ---------------- COMPANY WISE KEYWORDS (BY SENTIMENT) ----------------
    //                 if (!isset($companyKeywordsSummary[$company])) {
    //                     $companyKeywordsSummary[$company] = [
    //                         'positive' => [],
    //                         'negative' => [],
    //                     ];
    //                 }

    //                 if (!empty($review->keywords)) {
    //                     $words = explode(',', $review->keywords);
    //                     $sentiment = $review->sentiment;

    //                     foreach ($words as $word) {
    //                         $word = trim(strtolower($word));

    //                         if ($word === '') continue;

    //                         if (!isset($companyKeywordsSummary[$company][$sentiment][$word])) {
    //                             $companyKeywordsSummary[$company][$sentiment][$word] = 0;
    //                         }

    //                         $companyKeywordsSummary[$company][$sentiment][$word]++;
    //                     }
    //                 }
    //             }

    //             arsort($keywordCounts);
    //             $topKeywords = array_slice($keywordCounts, 0, 5, true);

    //             // Percentages
    //             $positive_percent = $total ? ($positive / $total) * 100 : 0;
    //             $neutral_percent  = $total ? ($neutral / $total) * 100 : 0;
    //             $negative_percent = $total ? ($negative / $total) * 100 : 0;

    //             // ---------------- PARAMETER + COMPANY SUMMARY ----------------
    //             $summary[$param][$company] = [
    //                 'total' => $total,

    //                 'positive_percent' => round($positive_percent),
    //                 'neutral_percent'  => round($neutral_percent),
    //                 'negative_percent' => round($negative_percent),

    //                 'positive_count' => $positive,
    //                 'neutral_count'  => $neutral,
    //                 'negative_count' => $negative,

    //                 'sentiment_score' => $total
    //                     ? round((($positive_percent - $negative_percent) * 5), 2)
    //                     : 0,

    //                 'top_keywords' => $topKeywords,
    //             ];

    //             // ---------------- OVERALL COMPANY SUMMARY ----------------
    //             if (!isset($companySummary[$company])) {
    //                 $companySummary[$company] = [
    //                     'total' => 0,
    //                     'positive' => 0,
    //                     'neutral' => 0,
    //                     'negative' => 0,
    //                 ];
    //             }

    //             $companySummary[$company]['total'] += $total;
    //             $companySummary[$company]['positive'] += $positive;
    //             $companySummary[$company]['neutral'] += $neutral;
    //             $companySummary[$company]['negative'] += $negative;
    //         }
    //     }

    //     // ---------------- FINAL COMPANY SENTIMENT SCORE ----------------
    //     foreach ($companySummary as $company => $data) {

    //         $total = $data['total'];

    //         $positive_percent = $total ? ($data['positive'] / $total) * 100 : 0;
    //         $neutral_percent  = $total ? ($data['neutral'] / $total) * 100 : 0;
    //         $negative_percent = $total ? ($data['negative'] / $total) * 100 : 0;

    //         $companySummary[$company]['positive_percent'] = round($positive_percent);
    //         $companySummary[$company]['neutral_percent']  = round($neutral_percent);
    //         $companySummary[$company]['negative_percent'] = round($negative_percent);

    //         $companySummary[$company]['sentiment_score'] = $total
    //             ? round(((($positive_percent - $negative_percent) / 100) * 5), 2)
    //             : 0;
    //     }

    //     // ---------------- FINAL COMPANY KEYWORDS (TOP 5 PER SENTIMENT) ----------------
    //     foreach ($companyKeywordsSummary as $company => $sentiments) {

    //         foreach (['positive', 'negative'] as $type) {

    //             if (!isset($companyKeywordsSummary[$company][$type])) {
    //                 continue;
    //             }

    //             arsort($companyKeywordsSummary[$company][$type]);

    //             $companyKeywordsSummary[$company][$type] = array_slice(
    //                 $companyKeywordsSummary[$company][$type],
    //                 0,
    //                 5,
    //                 true
    //             );
    //         }
    //     }

    //     $this->benchmarkSummary = $summary;
    //     $this->companySummary = $companySummary;
    //     $this->companyKeywordsSummary = $companyKeywordsSummary;

    //     dd($this->benchmarkSummary , $this->companySummary,  $this->companyKeywordsSummary );
    // }

    public function getScrapData()
    {
        $data = BenchmarkScrapData::with('benchmarkData')
            ->whereHas('benchmarkData', function ($q) {
                $q->where('client_id', $this->clientId);
            })
            ->latest()
            ->get();

        // Group benchmark wise
        // $benchmarkGroups = $data->groupBy('benchmark_id');
        $benchmarkGroups = $data->groupBy(function ($item) {
            return optional($item->benchmarkData)->main_company_name;
        });

        $finalData = [];

        foreach ($benchmarkGroups as $benchmarkId => $benchmarkData) {

            // Main company of CURRENT benchmark
            $mainCompany = optional(
                $benchmarkData->first()?->benchmarkData
            )->main_company_name;

            // ---------------- COMPANY LIST ----------------
            $companies = $benchmarkData
                ->pluck('company_name')
                ->unique()
                ->toArray();

            // Main company first
            $companyNames = collect($companies)
                ->sortBy(function ($company) use ($mainCompany) {
                    return trim($company) === trim($mainCompany) ? 0 : 1;
                })
                ->values()
                ->toArray();

            // ---------------- PARAMETERS ----------------
            $parameters = $benchmarkData
                ->pluck('parameter')
                ->unique()
                ->values()
                ->toArray();

            $summary = [];
            $companySummary = [];
            $companyKeywordsSummary = [];

            foreach ($parameters as $param) {

                foreach ($companyNames as $company) {

                    $reviews = $benchmarkData
                        ->where('parameter', $param)
                        ->where('company_name', $company);

                    $total = $reviews->count();

                    $positive = $reviews
                        ->where('sentiment', 'positive')
                        ->count();

                    $neutral = $reviews
                        ->where('sentiment', 'neutral')
                        ->count();

                    $negative = $reviews
                        ->where('sentiment', 'negative')
                        ->count();

                    $keywordCounts = [];

                    foreach ($reviews as $review) {

                        // Top keywords
                        if (!empty($review->keywords)) {

                            $words = explode(',', $review->keywords);

                            foreach ($words as $word) {

                                $word = trim(strtolower($word));

                                if ($word !== '') {

                                    $keywordCounts[$word] =
                                        ($keywordCounts[$word] ?? 0) + 1;
                                }
                            }
                        }

                        // Company keywords summary
                        if (!isset($companyKeywordsSummary[$company])) {

                            $companyKeywordsSummary[$company] = [
                                'positive' => [],
                                'negative' => [],
                            ];
                        }

                        if (!empty($review->keywords)) {

                            $words = explode(',', $review->keywords);

                            foreach ($words as $word) {

                                $word = trim(strtolower($word));

                                if ($word === '') {
                                    continue;
                                }

                                $sentiment = $review->sentiment;

                                if (
                                    !isset(
                                        $companyKeywordsSummary[$company][$sentiment][$word]
                                    )
                                ) {

                                    $companyKeywordsSummary[$company][$sentiment][$word] = 0;
                                }

                                $companyKeywordsSummary[$company][$sentiment][$word]++;
                            }
                        }
                    }

                    arsort($keywordCounts);

                    $topKeywords = array_slice(
                        $keywordCounts,
                        0,
                        5,
                        true
                    );

                    // Percentages
                    $positive_percent = $total
                        ? ($positive / $total) * 100
                        : 0;

                    $neutral_percent = $total
                        ? ($neutral / $total) * 100
                        : 0;

                    $negative_percent = $total
                        ? ($negative / $total) * 100
                        : 0;

                    // Parameter summary
                    $summary[$param][$company] = [

                        'total' => $total,

                        'positive_percent' => round($positive_percent),

                        'neutral_percent' => round($neutral_percent),

                        'negative_percent' => round($negative_percent),

                        'positive_count' => $positive,

                        'neutral_count' => $neutral,

                        'negative_count' => $negative,

                        'sentiment_score' => $total
                            ? round(
                                (($positive_percent - $negative_percent) * 5),
                                2
                            )
                            : 0,

                        'top_keywords' => $topKeywords,
                    ];

                    // Overall company summary
                    if (!isset($companySummary[$company])) {

                        $companySummary[$company] = [
                            'total' => 0,
                            'positive' => 0,
                            'neutral' => 0,
                            'negative' => 0,
                        ];
                    }

                    $companySummary[$company]['total'] += $total;
                    $companySummary[$company]['positive'] += $positive;
                    $companySummary[$company]['neutral'] += $neutral;
                    $companySummary[$company]['negative'] += $negative;
                }
            }

            // Final company scores
            foreach ($companySummary as $company => $companyData) {

                $total = $companyData['total'];

                $positive_percent = $total
                    ? ($companyData['positive'] / $total) * 100
                    : 0;

                $neutral_percent = $total
                    ? ($companyData['neutral'] / $total) * 100
                    : 0;

                $negative_percent = $total
                    ? ($companyData['negative'] / $total) * 100
                    : 0;

                $companySummary[$company]['positive_percent']
                    = round($positive_percent);

                $companySummary[$company]['neutral_percent']
                    = round($neutral_percent);

                $companySummary[$company]['negative_percent']
                    = round($negative_percent);

                $companySummary[$company]['sentiment_score']
                    = $total
                    ? round(
                        ((($positive_percent - $negative_percent) / 100) * 5),
                        2
                    )
                    : 0;
            }

            // Final keyword sort
            foreach ($companyKeywordsSummary as $company => $sentiments) {

                foreach (['positive', 'negative'] as $type) {

                    if (
                        !isset(
                            $companyKeywordsSummary[$company][$type]
                        )
                    ) {
                        continue;
                    }

                    arsort(
                        $companyKeywordsSummary[$company][$type]
                    );

                    $companyKeywordsSummary[$company][$type]
                        = array_slice(
                            $companyKeywordsSummary[$company][$type],
                            0,
                            5,
                            true
                        );
                }
            }

            // Reorder summary arrays based on companyNames
            $sortedBenchmarkSummary = [];

            foreach ($summary as $parameter => $companiesData) {

                foreach ($companyNames as $company) {

                    if (isset($companiesData[$company])) {

                        $sortedBenchmarkSummary[$parameter][$company]
                            = $companiesData[$company];
                    }
                }
            }

            $sortedCompanySummary = [];

            foreach ($companyNames as $company) {

                if (isset($companySummary[$company])) {

                    $sortedCompanySummary[$company]
                        = $companySummary[$company];
                }
            }

            $sortedKeywordSummary = [];

            foreach ($companyNames as $company) {

                if (isset($companyKeywordsSummary[$company])) {

                    $sortedKeywordSummary[$company]
                        = $companyKeywordsSummary[$company];
                }
            }

            // Store
            $finalData[$benchmarkId] = [

                'benchmarkSummary' => $sortedBenchmarkSummary,

                'companySummary' => $sortedCompanySummary,

                'companyKeywordsSummary' => $sortedKeywordSummary,

                'companyNames' => $companyNames,

                'mainCompany' => $mainCompany,

                'parameters' => $parameters,
            ];
        }

        $this->benchmarkData = $finalData;

        // dd($this->benchmarkData);
    }

    public function render()
    {
        return view('livewire.benchmarking');
    }
}
