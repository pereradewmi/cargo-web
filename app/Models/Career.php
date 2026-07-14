<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'category',
        'type',
        'location',
        'description',
        'status',
    ];

    // Status constants
    const STATUS_ACTIVE   = 1;
    const STATUS_INACTIVE = 0;
    const STATUS_DELETED  = 2;

    public function getStatusLabelAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_ACTIVE   => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_DELETED  => 'Deleted',
            default               => 'Unknown',
        };
    }

    // Scope: only non-deleted rows
    public function scopeVisible($query)
    {
        return $query->where('status', '!=', self::STATUS_DELETED);
    }
}
