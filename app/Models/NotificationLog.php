<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use BelongsToSchool;

    protected $table = 'notification_logs';

    protected $fillable = [
        'school_id', 'event', 'channel', 'recipient_type', 'recipient_id', 'user_id',
        'address', 'subject', 'body', 'status', 'provider', 'provider_message_id',
        'segments', 'cost', 'error', 'idempotency_key', 'related_type', 'related_id', 'sent_by',
    ];

    protected $casts = [
        'segments' => 'integer',
        'cost' => 'decimal:2',
    ];
}
