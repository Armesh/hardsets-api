<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;
use Response;
use Illuminate\Auth\Events\Verified;

class EmailVerificationController extends Controller
{
    public $apiUser;
    public $webUser;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() 
    {

    }

    /**
     * Mark the authenticated user's email address as verified.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */    
    public function verify(Request $request) 
    {   
        $this->webUser = \Auth::guard('web')->user();

        if($request->route('id') == $this->webUser->getKey() && $this->webUser->hasVerifiedEmail()) {
            return "Your email " . $this->webUser->email . " is already verified";
        }
        if ($request->route('id') == $this->webUser->getKey() &&
            $this->webUser->markEmailAsVerified()) {
            event(new Verified($this->webUser));
            
            return redirect($this->redirectToSPA());
        }
        //It likely failed cause other user logged in the session, logout. 
        else {
            \Auth::guard('web')->logout();
            $request->session()->invalidate();
            return 'Failed, try click the link in the email again';            
        }

    }


    /**
     * Resend the email verification notification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function resend(Request $request) 
    {
        $this->apiUser = \Auth::guard('api')->user();

        if ($this->apiUser->hasVerifiedEmail()) {
            abort(403, 'Your email ' . $this->apiUser->email . ' has been verified');
        }

        $this->apiUser->sendEmailVerificationNotification();

        return Response::success(['message'=>'Email Verification resent to ' . $this->apiUser->email]);
    }

    public function redirectToSPA() 
    {
        $base = \URL::to('/');
        $base = implode(array_slice(explode('/', preg_replace('/https?:\/\/(www\.)?/', '', $base)), 0, 1));
        $url = 'http://admin.' . $base;

        $tld = strrchr ($url, ".");
        $tld = substr($tld, 1 );

        if($tld == 'test') {
            return 'http://localhost:8080/#/';
        }

        return $url;
    }

}
