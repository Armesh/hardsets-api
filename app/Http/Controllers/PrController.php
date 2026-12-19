<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Auth;

class PrController extends APIController
{
    public function __construct(\Illuminate\Http\Request $request, \App\Models\Pr $model, \App\Transformers\PrTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\StorePr);
    }

    public function update(int $id)
    {
        $this -> setRequestValidator( new \App\Http\Requests\UpdatePr);
        return parent::update($id);
    }//update


}
