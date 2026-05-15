<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Benchmark;
use App\Models\BenchmarkParameter;
use App\Models\BenchmarkCompany;
use App\Models\User;

class BenchmarkScrapData extends Model
{
    use HasFactory;

    protected $table = 'benchmark_scrap_data';

    protected $fillable = [
        'benchmark_id',
        'company_name',
        'source',
        'search_query',
        'review_text',
        'rating',
        'review_date',
        'url',
        'scraped_at',
        'customer_segments',
        'sentiment',
        'keywords',
        'key_insights',
    ];

    protected $casts = [
        'review_date' => 'date',
        'scraped_at'  => 'datetime',
        'rating'      => 'float',
    ];

    public function benchmarkData()
    {
        return $this->belongsTo(Benchmark::class, 'benchmark_id');
    }
}
