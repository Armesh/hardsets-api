<?php

namespace App\Http\Middleware;
use Closure;

class MakeBlankInputsNullInRequest
{

    public function __construct()
    {

    }

    public function handle($request, Closure $next)
    {
        //Makes '' inputs to NULL
        foreach ($request->all() as $key=>$val ) {
            if($val === '') {
                //$request->offsetUnset($key);
                $request->merge(array($key => null));
            }
        }

        return $next($request);
    }
}
