<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


use App\Models\Bodyweight;
use App\Models\Pr;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Create the $super_user a super role
        $role = Role::where('name','=','super')->first();
        $super_user = factory(User::class) -> create([
            'username' => 'super',
            'email' => 'super@hardsets.co',
        ])->assignRole($role);

        //Create a template user
        $role = Role::where('name','=','normal')->first();
        $template_user = factory(User::class) -> create([
            'username' => 'template',
            'email' => 'template@hardsets.co',
        ])->assignRole($role);

        //Other users who are not super
        $other_roles = Role::where('name','!=','super')->get();
        $users = factory(User::class, 10)->create()->each(function ($user) use ($other_roles) {
                $user->assignRole($other_roles->random());
        });

        //factory(Bodyweight::class, 300)->create();
        //factory(Pr::class, 100)->create();
    }
}
