<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Auth;
use App\Models\User;
use Response;

class UserController extends APIController
{

    public function __construct(\Illuminate\Http\Request $request, \App\Models\User $model, \App\Transformers\UserTransformer $transformer ){
        parent::__construct( $request );
        $this -> setModel( $model );
        $this -> setFractalTransformer( $transformer );
        $this -> setRequestValidator( new \App\Http\Requests\UpdateUser);
    }

    public function changePass(Request $request) {
        $user = Auth::user();
        if (\Hash::check($request->input('old_pass'), $user->getAuthPassword())) {
            $user->password = $request->input('new_pass_hardset');
            $user->save();
            return \Redirect::back()->with('success', array("Password Changed!"));;
        }
        else {
            return redirect()->back()->withErrors(["Failed", "Old password is wrong!"]);
        }
    }

    public function setUsername(Request $request) {
        $user = \Auth::user();
        $username = strtolower(trim($request->input('username')));

        if(!preg_match('/^[A-Za-z0-9_]+$/',$username))
            abort(403, "Username can only contain alphanumeric characters and underscores only");

        if(preg_match('/\s/',$username))
            abort(403, "Username cannot contain spaces");

        $is_username_taken = User::where('username', $username)->exists();
        if($is_username_taken)
            abort(403, "Sorry but the username $username is already taken");

        if($user->username == null) {
            $user->username = $username;
            $user->save();
            return Response::success(['user' => $user]);
        }
        else if($user->username != null) {
            abort(403, 'You already have an username, username can only be set ONCE!');
        }

        return Response::success(['user' => $user]);
    }
}
