<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;

class Pr extends Model
{
    use OnlyOwnerCanSaveDel;

	protected $dates = ['date'];
    protected $fillable = array('exercise_id', 'user_id', 'program_id', 'weight', 'reps', 'video_url', 'date');
    protected $guarded = ['id'];
	public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new \App\Scopes\OrderScope('date','desc'));
    }

    public function user() {
        return $this->belongsTo('App\Models\User');
    }

    public function program() {
        return $this->belongsTo('App\Models\Program');
    }

    public function exercise() {
        return $this->belongsTo('App\Models\Exercise');
    }

    public static function avgMonthlyProgress($records) {
        if($records->count()<2) return 0;

    	//Sorting the personal records by latest to oldest
    	$records = $records->sortBy('date');
    	$records = $records->reverse();

    	//Get the latest record
    	$latest = $records[0];
    	//Get the record before the latest record
    	$latest2 = $records[1];

    	$weightProgress = $latest['weight']-$latest2['weight'];
    	$daysBetweenProgress =  $latest['date']->diff($latest2['date'])->format("%a");

    	$monthlyAvgProgress = ($weightProgress/$daysBetweenProgress)*30;
    	return round($monthlyAvgProgress, 2);
    }
}
