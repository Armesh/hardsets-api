<?php
namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Auth;

trait OnlyOwnerCanSaveDel
{
    /**
     * Automatically boot with Model, and register Events handler.
     */
    protected static function bootOnlyOwnerCanSaveDel()
    {
        static::creating(function (Model $model) {

            //$model is the one being created, but havent insert into db
            if(Auth::user()->id != $model->user->id) {
                abort(400, "You can only create " . basename(str_replace('\\', '/', static::class)) . " for yourself");
                return false;
            }
            return true;
        });

        static::updating(function (Model $model) {

            $modelInDB = static::find($model->id);

            if(Auth::user()->id != $modelInDB->user->id) {
                abort(400, "You can only update " . basename(str_replace('\\', '/', static::class)) . " that you own");
                return false;
            }

            //$model is the one after updated, but havent updated into db
            if (Auth::user()->id != $model->user->id) {
                abort(400, "You can only assign " .   basename(str_replace('\\', '/', static::class)) . " to yourself");
                return false;
            }
            return true;
        });

        static::deleting(function (Model $model) {

            if (Auth::user()->id != $model->user->id) {
                abort(400, "You can only delete " .   basename(str_replace('\\', '/', static::class)) . " that you own");
                return false;
            }
            return true;
        });

    }
}