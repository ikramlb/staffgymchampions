<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::create([
            'name'     => 'Younes',
            'username' => 'younes',
            'email'    => 'younes@gymchampion.ma',
            'password' => Hash::make('owner789'),
            'role'     => 'owner',
        ]);
        User::create([
            'name'     => 'Youssef',
            'username' => 'youssef',
            'email'    => 'youssef@gymchampion.ma',
            'password' => Hash::make('staff123'),
            'role'     => 'staff',
        ]);
        User::create([
            'name'     => 'Ahmed',
            'username' => 'ahmed',
            'email'    => 'ahmed@gymchampion.ma',
            'password' => Hash::make('staff456'),
            'role'     => 'staff',
        ]);
    }
}