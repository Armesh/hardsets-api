<?php

use Illuminate\Database\Seeder;

use App\Models\Program;
use App\Models\Day;
use App\Models\DayExercise;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(Program::class, 15)->create();
        factory(Day::class, 75)->create();
        factory(DayExercise::class, 400)->create();
    }
}
