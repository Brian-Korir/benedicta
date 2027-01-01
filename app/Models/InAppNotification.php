<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class InAppNotification extends Model
{
    use BelongsToSchool;

    protected $table = 'in_app_notifications';

    protected $fillable = [
        'school_id', 'user_id', 'event', 'title', 'body', 'icon',
        'action_url', 'related_type', 'related_id', 'read_at',
    ];

    protected $casts = ['read_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
