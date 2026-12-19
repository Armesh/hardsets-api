<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Auth;
use App\Models\DayExercise;
use App\Models\Program;

class ProgramController extends APIController
{
    public function __construct(\Illuminate\Http\Request $request, \App\Models\Program $model, \App\Transformers\ProgramTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\StoreProgram);
    }


    public function duplicate(int $id)
    {
        $ori_program = Program::findOrFail($id);
        //Replicate EXISTING Program
        $clonedProg = $ori_program->replicate();
        $clonedProg->name = $clonedProg->name . '-' . Auth::user()->username . '-' . \Carbon\Carbon::now()->timestamp;
        $clonedProg->user_id = Auth::user()->id;
        $clonedProg->push();

        //Then replicate its days
        foreach($ori_program->days as $ori_day)
        {
            $clonedDay = $ori_day->replicate();
            $clonedDay->program_id = $clonedProg->id;
            $clonedDay->push();

            //Then replicate exercises in the days
            foreach ($ori_day->exercises as $exr) {
                $day_exr = DayExercise::find($exr->pivot->id);
                $clonedDayExercise = $day_exr->replicate();
                $clonedDayExercise->day_id = $clonedDay->id;
                $clonedDayExercise->push();
            }
        }

	    \Artisan::call('cache-hardsets', [
		    'program_id' => $clonedProg -> id
	    ]);
        return parent::show($clonedProg -> id);
    }

    public function makeMaintenance(int $id) {
        $ori_program = Program::findOrFail($id);
        $clonedProg = $ori_program->replicate();
        
        $clonedProg->name = 'Maintenance-' . $clonedProg->name . '-' . Auth::user()->username . '-' . \Carbon\Carbon::now()->toDateTimeString();
        $clonedProg->user_id = Auth::user()->id;
        $clonedProg->push();

        $temp_arr = [];
        //Then replicate its days
        foreach($ori_program->days as $ori_day)
        {
            $clonedDay = $ori_day->replicate();
            $clonedDay->program_id = $clonedProg->id;
            $clonedDay->push();

            //Then replicate exercises in the days
            foreach ($ori_day->exercises as $exr) {
                $day_exr = DayExercise::find($exr->pivot->id);
                $clonedDayExercise = $day_exr->replicate();
                $clonedDayExercise->day_id = $clonedDay->id;
                
                //If the exercise already exist in any other day then just add to the original sets instead of another entry
                if(array_key_exists($clonedDayExercise->exercise_id, $temp_arr)) {
                    $dayExrInArray = $temp_arr[$clonedDayExercise->exercise_id];
                    $dayExrInArray->sets += $clonedDayExercise->sets;
                    $temp_arr[$clonedDayExercise->exercise_id] = $dayExrInArray;
                }
                else {
                    $temp_arr[$clonedDayExercise->exercise_id] = $clonedDayExercise;
                }
            } //foreach ($ori_day->exercises
        } //foreach($ori_program->days

        //Save the exercises into their days / commit to db
        foreach ($temp_arr as $clonedDayExercise) {
            $sets = $clonedDayExercise->sets;
            $sets = round($sets/3); // divide 3 cause maintenance volume
            $clonedDayExercise->sets = $sets;
            $clonedDayExercise->push();
        } //foreach ($temp_arr as $clonedDayExercise

        return parent::show($clonedProg -> id);
    } //public function makeMaintenance
}
