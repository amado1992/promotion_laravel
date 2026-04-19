<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Modules\User\Models\User;

class UserDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(RolTableSeeder::class);
        $this->call(PermissionTableSeeder::class);
        $this->call(RoleHasPermissionTableSeeder::class);

        $user = User::create([
            'name' => 'Administrador',
            'last_name' => 'del Sistema',
            'email' => 'admin@ryshop.com',
            'email_verified_at' => now(),
            'password' => 'Admin1234',
            'remember_token' => Str::random(10),
            'phone' => 12345678,
            'status' => 'Activo'
        ]);
        $user->assignRole('Super Administrador');

        Artisan::call('passport:install');
    }
}
