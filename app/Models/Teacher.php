<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = ['name'];

    public function scores()
    {
        return $this->hasMany(TeacherScore::class);
    }
}
