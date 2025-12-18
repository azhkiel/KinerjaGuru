<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriteriaWeight extends Model
{
    protected $table = 'criteria_weights';

    protected $fillable = ['criteria_id', 'weight'];

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
