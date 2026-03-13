<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionPlanningRule extends Model
{
    protected $table = 'action_planning_rules';

    protected $fillable = [
        'survey_id',
        'category_id',
        'rule_type',
        'config',
        'status',
        'created_by',
    ];

    /**
     * Automatically cast the JSON `config` column to/from an array.
     */
    protected $casts = [
        'config' => 'array',
        'status' => 'boolean',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
