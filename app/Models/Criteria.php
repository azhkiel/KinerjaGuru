<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criteria';

    protected $fillable = ['code', 'name'];

    public function weight()
    {
        return $this->hasOne(CriteriaWeight::class);
    }

    public function scores()
    {
        return $this->hasMany(TeacherScore::class);
    }
}
