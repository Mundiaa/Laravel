<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       $roles = [
            ['roleName' => 'Admin'],
            ['roleName' => 'Editor'],
            ['roleName' => 'Viewer'],
            ['roleName' => 'Student'],
            ['roleName' => 'Instructor'],
            ['roleName' => 'Guest'],
            ['roleName' => 'Moderator'],
        ];
        foreach ($roles as $role) {
           // \DB::table('roles')->insert($role);
        }

    }
}
