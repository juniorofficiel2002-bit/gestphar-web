<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAccess extends Model
{
    protected $table = 'user_accesses';

    protected $fillable = [
        'user_id',
        'release_id',
        'license_key',
        'is_active',
        'expires_at',
        'machine_id',
        'activated_at',
        'reset_count',
        'max_resets',
        'last_reset_at',
        'download_count',
        'max_downloads',
        'last_downloaded_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'activated_at' => 'datetime',
        'last_reset_at' => 'datetime',
        'last_downloaded_at' => 'datetime',
        'reset_count' => 'integer',
        'max_resets' => 'integer',
        'download_count' => 'integer',
        'max_downloads' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function release(): BelongsTo
    {
        return $this->belongsTo(Release::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function canReset(): bool
    {
        if ($this->reset_count >= $this->max_resets) {
            return false;
        }
        if ($this->last_reset_at && $this->last_reset_at->diffInHours(now()) < 24) {
            return false;
        }
        return true;
    }

    public function canDownload(): bool
    {
        return $this->is_active
            && !$this->isExpired()
            && $this->download_count < $this->max_downloads;
    }
}