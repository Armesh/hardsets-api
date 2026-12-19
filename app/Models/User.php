<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailTraitContract;
use Illuminate\Auth\MustVerifyEmail;

//https://github.com/irazasyed/jwt-auth-guard/issues/5#issuecomment-175152252
use Tymon\JWTAuth\Contracts\JWTSubject as JWTSubject;

class User extends Model implements AuthenticatableContract,
                                    AuthorizableContract,
                                    CanResetPasswordContract, JWTSubject, MustVerifyEmailTraitContract
{
    use Authenticatable, Authorizable, CanResetPassword, HasRoles, Notifiable, MustVerifyEmail;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['current_prog', 'gender'];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = ['password', 'remember_token', 'fb_uid'];

    public function programs() {
        return $this->hasMany('App\Models\Program');
    }

    public function exercises() {
        return $this->hasMany('App\Models\Exercise');
    }

    public function bodyweights() {
        return $this->hasMany('App\Models\Bodyweight');
    }

    public function prs() {
        return $this->hasMany('App\Models\Pr');
    }

    public function bodystat()
    {
        return $this->hasOne('App\Models\Bodystat', 'id', 'id');
    }
    /**
     * Get the identifier that will be stored in the subject claim of the JWT
     *
     * @return mixed
     */
    public function getJWTIdentifier(){
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT
     *
     * @return array
     */
    public function getJWTCustomClaims(){
        return [];
    }
}
