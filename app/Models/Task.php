<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'created_by',
        'submission_notes',
        'submitted_at',
        'admin_notes',
        'admin_responded_at',
        'admin_response',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'admin_responded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class)->where('type', 'task');
    }

    public function submissionAttachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class)->where('type', 'submission');
    }

    public function responseAttachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class)->where('type', 'response');
    }

    public function allAttachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function pointsTransactions(): HasMany
    {
        return $this->hasMany(PointsTransaction::class);
    }

    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }

    public function isResponded(): bool
    {
        return $this->admin_responded_at !== null;
    }
}
