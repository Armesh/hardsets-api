<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;
use Illuminate\Database\Eloquent\Builder;

class Program extends Model
{
    use OnlyOwnerCanSaveDel;

    protected $fillable = array('name', 'user_id', 'rest_bet_set', 'rest_bet_exr','notes');
    protected $dates = ['created_at','updated_at'];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new \App\Scopes\OrderScope('name','asc'));
    }

    public function user() {
        return $this->belongsTo('App\Models\User');
    }

    public function days()
    {
        return $this->hasMany('App\Models\Day');
    }

    // public function getRankAttribute() { //counts overlap
    //     return 1;
    //     if (! $this->rank) {
    //         $vol = $this->total_vol;
    //         foreach (Rank::all() as $rank) {
    //             if($vol >= $rank->limit_lower && $vol <= $rank->limit_upper ) {$this->rank = $rank->title;}
    //         }
    //     }//!$this->rank
    //     return $this->rank;
    // }//rankTitle

}