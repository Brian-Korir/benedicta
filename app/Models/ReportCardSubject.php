<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class ReportCardSubject extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'report_card_id', 'subject_id', 'subject_name',
        'score', 'level', 'comment', 'meta',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'meta' => 'array',
    ];

    public function reportCard()
    {
        return $this->belongsTo(ReportCard::class);
    }
}
