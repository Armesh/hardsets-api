<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Response;

class ResponseMacroServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        Response::macro('success', function ($data) {
            $content = ['status' => 'success', 'data' => $data];
            $response = Response::make($content);
            $response->header('Content-Type', 'application/json');
            return $response;
        });

        Response::macro('error', function ($msg, $statusCode = 403, $data = null) {
            $content = [
                'status' => 'error',
                'message' => $msg,
                'data' => $data
            ];
            $response = Response::make($content, $statusCode);
            $response->header('Content-Type', 'application/json');
            return $response;
        });

        //$e is an \Exception object, but don't typhint cause will 500 server error
        Response::macro('excep', function ($e) {
            $trace = (env('APP_DEBUG') ? $e->getTrace() : null);
            $content = [
                'status' => 'error',
                'message' => $e->getMessage(),
                'code' => $e->getStatusCode(),
                'trace' => $trace,
                'data' => null
            ];
            $response = Response::make($content, $e->getStatusCode());
            $response->header('Content-Type', 'application/json');
            return $response;
        });
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
