<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMessage extends Model
{
    public const TYPE_FEEDBACK = 'feedback';

    public const TYPE_EVENT_QUESTION = 'event_question';

    public const TYPE_APPLICATION_REVIEW = 'application_review';

    public const TYPE_EVENT_REVIEW = 'event_review';

    protected $fillable = [
        'user_id',
        'event_id',
        'type',
        'subject',
        'message',
        'rating',
        'is_visible',
        'admin_response',
        'responded_at',
        'responded_by',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_visible' => 'boolean',
            'responded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
