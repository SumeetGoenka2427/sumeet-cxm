<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_name',
        'survey_id',
        'category',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function hierarchyMembers()
    {
        return $this->hasMany(TeamHierarchyMember::class);
    }

    public function moderators()
    {
        return $this->hasMany(TeamModerator::class);
    }

    public function escalationLevels()
    {
        return $this->hasMany(EscalationLevel::class);
    }
}
