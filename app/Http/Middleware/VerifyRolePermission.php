<?php

namespace App\Http\Middleware;

use Route;
use Spatie\Permission\Models\Permission;

class VerifyRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, \Closure $next)
    {
        $route_name= Route::getFacadeRoot()->current()->getName();
        $user = \Auth::user();

        if(!$user) {
            abort(403, 'You must be authenticated with a valid token to have access');
        };

        //dd(Permission::where('name', $route_name)->exists());
        if(!Permission::where('name', $route_name)->exists()) {
            abort(403, "Permission " . $route_name . " does not exist");
        }

        $permission = $route_name;
        if (! $user->hasPermissionTo($permission)) {
            abort(403, "User $user->name does not have permission to access this route  ( $permission ).");
        }
        return $next($request);
    }
}
