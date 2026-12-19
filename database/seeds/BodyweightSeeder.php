<?php

use Illuminate\Database\Seeder;
use \Carbon\Carbon;

class BodyweightSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        //Create bw entries for each user for 4 months
        \App\Models\User::all()->each(function($user){
            $start_weight = mt_rand(55,90);

            for ($i=120; $i > 0 ; $i--) {
                $weight_to_add = array_rand([-0.08, -0.04, 0, 0.04, 0.08 ]);
                $start_weight += $weight_to_add;
                $today= Carbon::now();
                $bw = new \App\Models\Bodyweight;
                $bw->user_id = $user->id;
                $bw->value = $start_weight;
                $bw->date = $today->subDay($i);
                $bw->save();
            }
        });
    }
}
