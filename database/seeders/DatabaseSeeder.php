<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::where('email', 'ahmad.fadhil@mail.ugm.ac.id')->doesntExist()) {
            $this->call([
                MemberSeeder::class,
            ]);
        }

        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'Administrator komunitas dan pengelola program']
        );

        User::updateOrCreate(
            ['email' => 'admin@ssologin.test'],
            [
                'name' => 'Admin KMID',
                'password' => 'password123',
                'role_id' => $adminRole->id,
                'level' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
