<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenchmarkParameter extends Model
{
    protected $fillable = [
        'benchmark_id',
        'parameter_name',
    ];

    public function benchmark()
    {
        return $this->belongsTo(Benchmark::class);
    }
}
