<?php

namespace App\Providers;

use App\Models\Day;
use Illuminate\Support\ServiceProvider;
use App\Models\DayExercise;
use App\Models\Program;
use App\Models\User;
use App\Repositories\ProgramRepository;
use Redis;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //On create or delete Program
        Program::created(function ($program) {
	        \Artisan::call('cache-hardsets', [
		        'program_id' => $program -> id
	        ]);            return true;
        });

        Program::deleted(function ($program) {
            Redis::del('program:' . $program->id);
            return true;
        });

	    Day::created(function ($day) {
		    $program = $day -> program;
		    \Artisan::call('cache-hardsets', [
			    'program_id' => $program -> id
		    ]);
		    return true;
	    });

	    Day::deleted(function ($day) {
		    $program = $day -> program;
		    \Artisan::call('cache-hardsets', [
			    'program_id' => $program -> id
		    ]);
		    return true;
	    });

        //On create or update DayExercise
        DayExercise::saved(function ($de) {
	        $program = $de -> day -> program;
	        \Artisan::call('cache-hardsets', [
		        'program_id' => $program -> id
	        ]);
	        return true;
        });
        DayExercise::deleted(function ($de) {
            $program = $de -> day -> program;
	        \Artisan::call('cache-hardsets', [
		        'program_id' => $program -> id
	        ]);
            return true;
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->environment() !== 'production') {
            //$this->app->register(\Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider::class);
        }
    }
}
