<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');

//Auth Routes
Route::post('/register', ['as' => 'register', 'uses' => 'AuthController@register']);
Route::post('/password-login', ['as' => 'password-login', 'uses' => 'AuthController@passwordLogin']);
Route::post('/fb-login', ['as' => 'fb-login', 'uses' => 'AuthController@fbLogin']);


Route::group(['middleware' => ['auth:api']], function () {
	//this route is here because user should be able to login even when email not yet verified
	Route::get('/user-from-token',  ['as' => 'user-from-token', 'uses' => 'AuthController@userFromToken']);

	Route::get('/email/resend', ['as' => 'api.verification.resend', 'uses' => 'EmailVerificationController@resend'])->middleware('throttle:6,1'); 
});

Route::group(['middleware' => ['auth:api', 'verified', 'has.role.perm', ]], function () {

		Route::put('/set-my-username', ['as' => 'set-username', 'uses' => 'UserController@setUsername']);

		//Chart Routes
		Route::get('charts/program/{program}/hardsets',['as' => 'charts-program-hardsets', 'uses' => 'ChartController@hardsets']);
		Route::get('charts/program/{program}/reps', ['as' => 'charts-program-reps', 'uses' => 'ChartController@reps']);

		Route::post('/clone/program/{id}', ['as' => 'clone-program', 'uses' => 'ProgramController@duplicate']);

		Route::post('/make_maintenance/program/{id}', ['as' => 'make_maintenance-program', 'uses' => 'ProgramController@makeMaintenance']);

		//Search Routes
		Route::post('search/exercise', ['as' => 'search-exercise', 'uses' => 'ExerciseController@search']);
		Route::post('search/bodyweight', ['as' => 'search-bodyweight', 'uses' => 'BodyweightController@search']);
		Route::post('search/pr', ['as' => 'search-pr', 'uses' => 'PrController@search']);

		//Rest Routes
		Route::resource('user', 'UserController');
		Route::resource('program', 'ProgramController');
		Route::resource('day', 'DayController');
		Route::resource('day_exercise', 'DayExerciseController');
		Route::resource('exercise_muscle', 'ExerciseMuscleController');
		Route::resource('exercise', 'ExerciseController');
		Route::resource('muscle', 'MuscleController');
		Route::resource('pr', 'PrController');
		Route::resource('bodyweight', 'BodyweightController');
		Route::resource('bodystat', 'BodyStatController');
});
