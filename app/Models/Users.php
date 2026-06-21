<?php

namespace App\Domains\Users\Models;

use App\Models\Role;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'uuid',
        'name',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'status' => 'boolean',
    ];


    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {

            if (!$user->uuid) {
                $user->uuid = Str::uuid();
            }

        });
    }


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_user'
        );
    }


    public function permissions()
    {
        return $this->roles()
            ->with('permissions');
    }


    public function tokens()
    {
        return $this->hasMany(
            Token::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */


    public function isActive(): bool
    {
        return $this->status === true;
    }


    public function hasRole(string $role): bool
    {
        return $this->roles()
            ->where('name', $role)
            ->exists();
    }


    public function hasPermission(string $permission): bool
    {
        return $this->roles()
            ->whereHas(
                'permissions',
                fn($query) =>
                    $query->where('name', $permission)
            )
            ->exists();
    }
}