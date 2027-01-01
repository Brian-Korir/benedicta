<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class SubStrand extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'strand_id', 'code', 'name', 'sequence'];

    protected $casts = ['sequence' => 'integer'];

    public function strand()
    {
        return $this->belongsTo(Strand::class);
    }
}
