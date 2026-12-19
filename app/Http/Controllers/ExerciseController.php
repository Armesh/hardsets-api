<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Muscle;
use Illuminate\Http\Request;
use Auth;
use DB;

class ExerciseController extends APIController
{
    public function __construct(\Illuminate\Http\Request $request, Exercise $model, \App\Transformers\ExerciseTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\StoreExercise);
    }

    public function store()
    {
        $this -> registerPostSaveCallback( function( $model ) {
            $this -> registerMuscles($this->request, $model);
        });
        return parent::store();
    }//store

    public function update(int $id)
    {
        $this -> setRequestValidator( new \App\Http\Requests\UpdateExercise);
        $this -> registerPostSaveCallback( function( $model ) {
            $this -> registerMuscles($this->request, $model);
        });
        return parent::update($id);
    }//update

    public function registerMuscles(Request $request, Exercise $exercise) {

        if(Auth::user()->id != $exercise->user_id) {
            abort(400, "You can only update exercise that you own");
            return false;
        }

        $pri_muscles = $this->getParam('primary_muscles', $request);
        $sec_muscles = $this->getParam('secondary_muscles', $request);

        DB::table('exercise_muscle')->where([
            ['exercise_id', '=', $exercise->id],
        ])->delete();

        if(!empty($pri_muscles)) {        
            //Register Primary Muscles
            $pri_muscles = Muscle::findMany($pri_muscles );
            foreach ($pri_muscles as $pri_muscle) {
                $exercise->muscles()->save($pri_muscle, ['role' => 'primary']);
            }//foreach
        } //if

        if(!empty($sec_muscles)) {        
            //Register Secondary Muscle
            $sec_muscles = Muscle::findMany($sec_muscles );
            foreach ($sec_muscles as $sec_muscle) {
                $exercise->muscles()->save($sec_muscle, ['role' => 'secondary']);
            }//foreach
        } //if

    } //registerMuscles

}
