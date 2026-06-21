<?php

namespace App\Domains\Permissions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Permission extends Model
{
    protected $table = 'permissions';


    protected $fillable = [
        'uuid',
        'name',
        'description',
        'module',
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

        static::creating(function ($permission) {

            if (!$permission->uuid) {
                $permission->uuid = Str::uuid();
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
            'permission_role'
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



    public function getModuleAttribute()
    {
        return ucfirst(
            $this->attributes['module']
        );
    }
}