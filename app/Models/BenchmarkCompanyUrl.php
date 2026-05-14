<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenchmarkCompanyUrl extends Model
{
    protected $fillable = [
        'benchmark_company_id',
        'url',
    ];

    public function company()
    {
        return $this->belongsTo(BenchmarkCompany::class, 'benchmark_company_id');
    }
}
