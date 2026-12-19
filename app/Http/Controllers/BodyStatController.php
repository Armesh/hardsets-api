<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Auth;

class BodystatController extends APIController
{
    public function __construct(\Illuminate\Http\Request $request, \App\Models\Bodystat $model, \App\Transformers\BodystatTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\StoreBodystat);
    }
}
