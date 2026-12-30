<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HackathonFormField extends Model
{
    protected $fillable = [
        'hackathon_id',
        'label',
        'type',
        'is_required',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
        ];
    }

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }
}