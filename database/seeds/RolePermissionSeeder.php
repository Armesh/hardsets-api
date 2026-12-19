<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('role_has_permissions')->truncate();
		DB::statement('SET FOREIGN_KEY_CHECKS=1');

    	//Make Roles
		$role_super = Role::create(['name' => 'super']);
		$role_normal = Role::create(['name' => 'normal']);

		//Make each route name as a permission
        $routes = Route::getRoutes();
		foreach ($routes as $route) {
			$route_name = $route->getName();
			if($route_name == null) continue;

			$permission = Permission::firstOrCreate(['name' => $route_name]);
		}


		//Super has all permissions
		$role_super->givePermissionTo(Permission::all());
		//Permisions for normal
		$role_normal->givePermissionTo(Permission::all());
		$role_normal->revokePermissionTo([
			'muscle.store','muscle.update','muscle.destroy'
		]);
    }
}
