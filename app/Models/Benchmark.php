<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benchmark extends Model
{
    protected $fillable = [
        'client_id',
        'main_company_name',
    ];

    // Benchmark has many parameters
    public function parameters()
    {
        return $this->hasMany(BenchmarkParameter::class);
    }

    // Benchmark has many comparison companies
    public function companies()
    {
        return $this->hasMany(BenchmarkCompany::class);
    }

    // Benchmark belongs to client/user
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function scrapData()
    {
        return $this->hasMany(BenchmarkScrapData::class, 'benchmark_id');
    }
}
