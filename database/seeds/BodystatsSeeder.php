<?php

use Illuminate\Database\Seeder;

class BodystatsSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::all()->each(function($user){
            $user->bodystat()->save(factory(\App\Models\Bodystat::class)->make());
        });
    }
}
