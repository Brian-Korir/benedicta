<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Strand extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'subject_id', 'grade_level_id', 'code', 'name', 'sequence'];

    protected $casts = ['sequence' => 'integer'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function subStrands()
    {
        return $this->hasMany(SubStrand::class)->orderBy('sequence');
    }
}
