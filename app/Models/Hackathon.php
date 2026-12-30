<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hackathon extends Model
{

    use HasFactory;

    protected $fillable = [
        'organization_id',
        'name',
        'logo',
        'type',
        'field',
        'description',
        'objectives',
        'location',
        'start_date',
        'end_date',
        'target_participants',
        'sponsors_partners',
        'prizes',
        'status',
        'target_audience',
        'min_age',
        'max_age',
        'target_majors',
        'min_team_members',
        'max_team_members',
        'additional_conditions',
        'require_project_idea',

    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'prizes' => 'array',
            'target_majors' => 'array',
            'require_project_idea' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function tracks()
    {
        return $this->hasMany(HackathonTrack::class);
    }

    public function phases()
    {
        return $this->hasMany(HackathonPhase::class);
    }

    public function formFields()
    {
        return $this->hasMany(HackathonFormField::class)
            ->orderBy('sort_order');
    }
}