<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Auth;
use Response;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Facebook;
use Log;
use Illuminate\Auth\Events\Verified;

class AuthController extends APIController
{
	public function passwordLogin() {
		$token = \Auth::attempt(['email' => $this->request->input('email'), 'password' => $this->request->input('password')]);

		if(!$token) {
			abort(400, "Wrong email or password");
		}

		$token = 'Bearer ' . $token;
		$user = User::where('id', Auth::user()->id)->with('programs', 'prs', 'bodystat', 'roles')->first();

		return Response::success(['token' => $token , 'user' => $user]);
	}

	public function register() {
		//Create user
		$this->doValidation($this->request, new \App\Http\Requests\StoreUser);

		$new_user = new User;
		$new_user->email = $this->request->input('email');
		$new_user->password = \Hash::make($this->request->input('password'));
		$new_user->gender = $this->request->input('gender');
		$new_user->save();
		$role = Role::where('name','=','normal')->first();
		$new_user->assignRole($role);

		//Create bodystat for user
		\App\Models\Bodystat::flushEventListeners();
		$new_user->bodystat()->save(factory(\App\Models\Bodystat::class)->make());

		//Return created user
		$user = User::where('id', $new_user->id)->with('programs', 'prs', 'bodystat', 'roles')->first();
		$token = \Auth::tokenById($user->getKey());
		$token = 'Bearer ' . $token;

        if(env('AUTO_VERIFY_NEW_USER')) { //So need verify email
	        $webUser = \Auth::guard('web')->loginUsingId($user->id);
	        if ($webUser->markEmailAsVerified()) {
	            event(new Verified($webUser));
	        }
    	} else {
 			event(new \Illuminate\Auth\Events\Registered($user)); //this will trigger SendEmailVerificationNotification. You will get error if SMTP not setup.   		
    	}

		return Response::success(['token' => $token , 'user' => $user]);
	}

	public function fbLogin() {
		$fbToken = $this->request->input('fbToken');
		if(!$fbToken) abort(400, 'Invalid Token');

		//If the token is invalid graph will surely throw error
        try {
            $response = Facebook::get('/me?fields=email,gender,picture.width(300).height(300)', $fbToken);
        } catch(\Facebook\Exceptions\FacebookResponseException $e) {
            // When Graph returns an error
            $error = "Graph returned an error: " . $e->getMessage();
            Log::error($error);
            abort(400, $error);
        } catch(\Facebook\Exceptions\FacebookSDKException $e) {
            // When validation fails or other local issues
            $error = "Facebook SDK returned an error: " . $e->getMessage();
            Log::error($error);
            abort(400, $error);
        }

		
		$FB_user = $response->getGraphUser();

		// Get user from DB
		$user = $user = User::where('email','=',$FB_user['email'])->with('programs', 'prs', 'bodystat', 'roles')->first();

		// If user not found, make one
		if(!$user) {
			$new_user = new User;
			$new_user->email = $FB_user['email'];
			$new_user->password = \Hash::make(str_random(10)); //A random password is still set so it's not vunerable to normal logins
			$new_user->fb_uid = $FB_user['id'];
			$new_user->save();

			$role = Role::where('name','=','normal')->first();
			$new_user->assignRole($role);

			\App\Models\Bodystat::flushEventListeners();
			$new_user->bodystat()->save(factory(\App\Models\Bodystat::class)->make());

			$user = User::where('id', $new_user->id)->with('programs', 'prs', 'bodystat', 'roles')->first();
			$user->markEmailAsVerified(); //fb sso no ned verify email
		}

		//Update profile picture and gender of user
		$user->fb_pic = $FB_user['picture']['url'];
		$user->gender = 'm';//($FB_user['gender'] == 'female' ? 'f' : 'm');
		$user->save();

		$token = \Auth::tokenById($user->getKey());
		$token = 'Bearer ' . $token;

		return Response::success(['token' => $token , 'user' => $user]);
	}

	public function userFromToken(){
		$user = \Auth::user();

		if($user)
			$user = \App\Models\User::where('id', $user->id)->with('programs', 'prs', 'bodystat')->first();

		return Response::success(['user' => $user]);
	}
}
