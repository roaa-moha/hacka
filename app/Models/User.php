<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'phone',
    'gender',
    'age',
    'avatar',
    'status',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'age' => 'integer',
            'password' => 'hashed',
        ];
    }

// الجهات التي يمتلك المستخدم حسابها
    public function ownedOrganizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->wherePivot('is_owner', true)
            ->withPivot('is_owner')
            ->withTimestamps();
    }

// الجهات التي ينتمي إليها المستخدم كعضو
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->wherePivot('is_owner', false)
            ->withPivot('is_owner')
            ->withTimestamps();
    }

    public function participant(): HasOne
    {
        return $this->hasOne(Participant::class);
    }

        // جميع الجهات المرتبطة بالمستخدم
    public function allOrganizations(): BelongsToMany
    {
        return $this->belongsToMany(
            Organization::class,
            'organization_user'
        )
            ->withPivot('is_owner')
            ->withTimestamps();
    }
}
