<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{

  public function run(): void{
    $user = User::create(['name' => 'super_admin', 'email' => 'super_admin@test.com','password' => bcrypt('password')]);
      $role = Role::create(['name' => 'Admin']);
      $permissions = Permission::pluck('id','id')->all();
      $role->syncPermissions($permissions);
      $user->assignRole([$role->id]);}
}