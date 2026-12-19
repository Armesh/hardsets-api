<?php

use Illuminate\Database\Seeder;

class MusclesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('muscles')->delete();
        
        \DB::table('muscles')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Abdominals',
            ),
            1 => 
            array (
                'id' => 18,
                'name' => 'Anterior Delts',
            ),
            2 => 
            array (
                'id' => 6,
                'name' => 'Back',
            ),
            3 => 
            array (
                'id' => 2,
                'name' => 'Biceps',
            ),
            4 => 
            array (
                'id' => 21,
                'name' => 'Brachioradialis',
            ),
            5 => 
            array (
                'id' => 7,
                'name' => 'Calves',
            ),
            6 => 
            array (
                'id' => 4,
                'name' => 'Chest',
            ),
            7 => 
            array (
                'id' => 15,
                'name' => 'Glutes',
            ),
            8 => 
            array (
                'id' => 5,
                'name' => 'Hamstrings',
            ),
            9 => 
            array (
                'id' => 19,
                'name' => 'Lateral Delts',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'Lower Back',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Quadriceps',
            ),
            12 => 
            array (
                'id' => 20,
                'name' => 'Rear Delts',
            ),
            13 => 
            array (
                'id' => 13,
                'name' => 'Traps',
            ),
            14 => 
            array (
                'id' => 10,
                'name' => 'Triceps',
            ),
        ));
        
        
    }
}