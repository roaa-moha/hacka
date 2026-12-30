<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HackathonPhase extends Model
{
    protected $fillable = [
        'hackathon_id',
        'phase_key',
        'start_date',
        'end_date',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_enabled' => 'boolean',
        ];
    }

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }
}