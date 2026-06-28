<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    /**
     * These columns can be mass assigned.
     */
    protected $fillable = [
        'admin_id',
        'title',
        'content',
        'image',
    ];

    /**
     * A Blog belongs to one Admin.
     *
     * Example:
     * Blog "Laravel Tutorial"
     * created by
     * Admin "Neha"
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}