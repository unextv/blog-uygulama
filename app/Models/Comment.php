<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = [
        'post_id',
        'user_id',
        'name',
        'email',
        'content',
        'is_approved',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

        public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

        public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

        public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

        public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

        public function getAuthorName(): string
    {
        return $this->user ? $this->user->name : $this->name;
    }

        public function getAuthorEmail(): ?string
    {
        return $this->user ? $this->user->email : $this->email;
    }
}
