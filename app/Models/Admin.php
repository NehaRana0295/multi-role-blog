<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $fillable =
    [
        'name',
        'email',
        'password'
    ];

    protected $hidden =
    [
        'password',
        'remember_token'
    ];

    /**
     * One Admin can create many blogs.
     */
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }
}