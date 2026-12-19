<?php

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(App::environment() == 'local') {
            $this->truncateDB();

            Model::unguard();

            $this->call(RolePermissionSeeder::class);
            $this->call(UserSeeder::class);


            #iseed_start
            // here all the calls for newly generated seeds from iseed will be stored.
            $this->call(ExercisesTableSeeder::class);
            $this->call(MusclesTableSeeder::class);
            $this->call(ExerciseMuscleTableSeeder::class);
            #iseed_end
            
            $this->call(BodystatsSeeder::class);
            $this->call(BodyweightSeeder::class);
            $this->call(ProgramSeeder::class);

            Model::reguard();
        } // App::environment() == 'local'
    } // run()

    private function truncateDB() {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('users')->truncate();
        DB::table('user_has_permissions')->truncate();
        DB::table('user_has_roles')->truncate();
        DB::table('permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('role_has_permissions')->truncate();
        DB::table('users')->truncate();
        DB::table('bodystats')->truncate();
        DB::table('prs')->truncate();
        DB::table('bodyweights')->truncate();
        DB::table('programs')->truncate();
        DB::table('days')->truncate();
        DB::table('day_exercise')->truncate();
        DB::table('exercises')->truncate();
        DB::table('muscles')->truncate();
        DB::table('exercise_muscle')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
