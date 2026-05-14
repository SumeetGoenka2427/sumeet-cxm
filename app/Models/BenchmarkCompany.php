<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenchmarkCompany extends Model
{
    protected $fillable = [
        'benchmark_id',
        'company_name',
    ];

    public function benchmark()
    {
        return $this->belongsTo(Benchmark::class);
    }

    public function urls()
    {
        return $this->hasMany(BenchmarkCompanyUrl::class);
    }
}
