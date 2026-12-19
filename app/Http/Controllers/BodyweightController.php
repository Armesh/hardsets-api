<?php

namespace App\Http\Controllers;


class BodyweightController extends APIController
{

    public function __construct(\Illuminate\Http\Request $request, \App\Models\Bodyweight $model, \App\Transformers\BodyweightTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\StoreBodyweight);
    }
}
