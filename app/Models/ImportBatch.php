<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class ImportBatch extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'type', 'original_name', 'stored_path',
        'total_rows', 'created_count', 'updated_count', 'linked_count',
        'skipped_count', 'error_count', 'errors', 'summary',
        'status', 'imported_by',
    ];

    protected $casts = [
        'errors' => 'array',
        'summary' => 'array',
        'total_rows' => 'integer',
        'created_count' => 'integer',
        'updated_count' => 'integer',
        'linked_count' => 'integer',
        'skipped_count' => 'integer',
        'error_count' => 'integer',
    ];
}
