<?php

namespace App\Domains\Permissions\Models;

use App\Domains\Users\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Role extends Model
{
    protected $table = 'roles';


    protected $fillable = [
        'uuid',
        'name',
        'description',
        'status',
    ];


    protected $casts = [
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

        static::creating(function ($role) {

            if (!$role->uuid) {
                $role->uuid = Str::uuid();
            }

        });
    }



    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'role_user'
        );
    }



    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'permission_role'
        );
    }



    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */


    public function hasPermission(
        string $permission
    ): bool {

        return $this->permissions()
            ->where('name', $permission)
            ->exists();
    }


    public function isActive(): bool
    {
        return $this->status === true;
    }
}