<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;
use Nicolaslopezj\Searchable\SearchableTrait;
use Illuminate\Database\Eloquent\Builder;

class Exercise extends Model
{
    use OnlyOwnerCanSaveDel;
    use SearchableTrait;

	//protected $appends = array('primary_muscles', 'secondary_muscles');
    protected $guarded = ['id','created_at','updated_at'];
    protected $fillable = array('name', 'direction', 'mechanics', 'video', 'user_id');

    public $searchable = [
        'columns' => [
            'exercises.name' => 10,
            'exercises.id' => 2,
        ]
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('NoPlaceholder', function (Builder $builder) {
            $builder->where('exercises.name', 'not like', '%PlaceHolderxx%');
        });
    }

    public function muscles() {
        return $this->belongsToMany('App\Models\Muscle')->withPivot('role');
    }

    public function prs() {
        return $this->hasMany('App\Models\Pr');
    }

    public function days() {
        return $this->belongsToMany('App\Models\Day')->withPivot('id','exercise_id', 'day_id', 'sets', 'reps', 'seq', 'weight', 'intensity','weight_updated_at');
    }

    public function user() {
        return $this->belongsTo('App\Models\User');
    }

    /*
    public function getPrimaryMuscleAttribute() {
    	return $this->muscles()->where('role','=','primary')->first();
    }

    public function getSecondaryMusclesAttribute() {
    	return $this->muscles()->where('role','=','secondary')->get();
    }
    */
}
