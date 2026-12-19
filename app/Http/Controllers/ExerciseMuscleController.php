<?php

namespace App\Http\Controllers;


class ExerciseMuscleController extends APIController
{
    public function __construct(\Illuminate\Http\Request $request, \App\Models\ExerciseMuscle $model, \App\Transformers\BasicTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\StoreDayExercise);
    }
}
