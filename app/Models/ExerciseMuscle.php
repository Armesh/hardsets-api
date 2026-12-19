<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseMuscle extends Model
{
    protected $guarded = array('id');
    public $timestamps = false;

    protected $table = 'exercise_muscle';

    public function muscle()
    {
        return $this->belongsTo('App\Models\Muscle');
    }

    public function exercise() {
        return $this->belongsTo('App\Models\Exercise');
    }
}