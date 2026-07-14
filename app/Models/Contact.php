<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contact_us';

    protected $fillable = [
        'name',
        'company',
        'phone',
        'email',
        'type',
        'description',
        'status',
    ];

    // Status constants
    const STATUS_UNREAD = 1;
    const STATUS_READ   = 0;

    public function getStatusLabelAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_UNREAD => 'Unread',
            self::STATUS_READ   => 'Read',
            default             => 'Unknown',
        };
    }

    // Scope: only unread messages
    public function scopeUnread($query)
    {
        return $query->where('status', self::STATUS_UNREAD);
    }

    // Scope: only read messages
    public function scopeRead($query)
    {
        return $query->where('status', self::STATUS_READ);
    }
}
