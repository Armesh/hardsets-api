<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;

class Bodystat extends Model
{
    use OnlyOwnerCanSaveDel;

    protected $fillable = array( 'chest', 'arms', 'forearms', 'neck', 'thighs', 'calves', 'height', 'wrist', 'ankle');

    protected $dates = [];

    public $timestamps = false;

    public $incrementing = false;

    public function user() {
        return $this->belongsTo('App\Models\User', 'id', 'id');
    }

}