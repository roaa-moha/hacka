<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'description',
        'logo',
        'document',
        'website',
        'address',
        'status',
        'rejection_reason',
    ];

    public function owners(): BelongsToMany
        {
            return $this->belongsToMany(User::class)
                ->wherePivot('is_owner', true)
                ->withPivot('is_owner')
                ->withTimestamps();
        }

        // مستخدمو الشركة فقط
        public function users(): BelongsToMany
        {
            return $this->belongsToMany(User::class)
                ->wherePivot('is_owner', false)
                ->withPivot('is_owner')
                ->withTimestamps();
        }

        public function hackathons()
        {
            return $this->hasMany(Hackathon::class);
        }
}
