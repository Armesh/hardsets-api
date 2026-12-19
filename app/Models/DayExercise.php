<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;

class DayExercise extends Model
{
    use OnlyOwnerCanSaveDel;

    protected $fillable = ['exercise_id','day_id','sets','reps','weight','seq','intensity','weight_updated_at'];
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new \App\Scopes\OrderScope('seq','asc'));
    }

    protected $table = 'day_exercise';

    public function day()
    {
        return $this->belongsTo('App\Models\Day');
    }

    public function exercise() {
        return $this->belongsTo('App\Models\Exercise');
    }

    public function user() {
        return $this->day->program->user();
    }
    // public function getRepsAttribute($value)
    // {
    //     if($this->auto_reps) {
    //         //$this->day->program->reps_per_set;
    //         return 5;
    //     }
    //     return $value;
    // }

    // /**
    //  * Calculates the exercise weight based on the selected difficulity for the program
    //  *
    //  * @return float|string
    //  */
    // public function getWeightAttribute($value)
    // {
    //     if($this->auto_weight && $this->auto_reps){
    //             $program = $this->day->program;

    //             $reps = $program->reps_per_set;
    //             $sets = $this->sets;
    //             $rm = $reps + $sets -1;
    //             $rm_after_diff = $rm + $program->difficulity;

    //             if($rm_after_diff > 15){
    //                 return "Exceeded 15RM";
    //             }
    //             else if( $rm_after_diff - $reps > 3 ) {
    //                 return "First Set RPE less than 7. No longer a hardset";
    //             }
    //             $weight = $this->one_rm / (36/(37- $rm_after_diff) );
    //             return $weight = round($weight/$this->increment, 0) * $this->increment;
    //     }
    //     else if($this->auto_weight){
    //             $program = $this->day->program;
    //             $reps = $this->reps;
    //             $sets = $this->sets;
    //             $rm = $reps + $sets -1;
    //             $rm_after_diff = $rm + $program->difficulity;

    //             if($rm_after_diff > 15){
    //                 return "Exceeded 15RM";
    //             }
    //             else if( $rm_after_diff - $reps > 3 ) {
    //                 return "First Set RPE less than 7. No longer a hardset";
    //             }
    //             $weight = $this->one_rm / (36/(37- $rm_after_diff) );
    //             return $weight = round($weight/$this->increment, 0) * $this->increment;
    //     }

    //     return $value;
    // }

}