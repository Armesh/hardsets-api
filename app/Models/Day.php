<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;

class Day extends Model
{
    use OnlyOwnerCanSaveDel;

    protected $fillable = array('name', 'program_id', 'seq');
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new \App\Scopes\OrderScope('seq','asc'));
    }

    public function program()
    {
        return $this->belongsTo('App\Models\Program');
    }

    public function user() {
        return $this->program->user();
    }

    public function exercises() {
        return $this->belongsToMany('App\Models\Exercise')->withPivot('id','exercise_id', 'day_id', 'sets', 'reps', 'seq', 'weight', 'intensity', 'weight_updated_at')
        ->orderBy('seq');
    }

    // public function dayExercises() {
    //     return $this->hasMany('App\Models\DayExercise');
    // }


}