<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\OnlyOwnerCanSaveDel;

class Bodyweight extends Model
{
    use OnlyOwnerCanSaveDel;

	protected $dates = ['date', 'created_at','updated_at'];

    protected $guarded = ['id','created_at','updated_at'];

    protected $casts = [
        'value' => 'double',
    ];

    public function user() {
        return $this->belongsTo('App\Models\User');
    }

    public static function changeAmount($bws, $days) {
        //Intial variables fetching
        $filledBws = fillAllBws($bws,$days);
        return 0;
        // if(!is_object($filledBws)) { return $filledBws;}
        // //Get latest bw
        // $latestBw = $filledBws[0];
        // //Get ealier x day bw
        // if(array_key_exists($filledBws[$days])){
        //     $earlierBw = $filledBws[$days];
        // }
        // else {
        //     return 0;
        // }
        // //latest minus earlier
        // $change =  round($latestBw->value - $earlierBw->value, 2);

        // if($change >= 0) {$change = '+' . $change;}
        // return $change;
    }

}//Bodyweight
