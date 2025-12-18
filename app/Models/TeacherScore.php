<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherScore extends Model
{
    protected $table = 'teacher_scores';

    public $timestamps = false;

    protected $fillable = [
        'teacher_id',
        'criteria_id',
        'score'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
