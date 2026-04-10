<?php

namespace Database\Seeders;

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
    $users = [
        [
            'name' => 'Mamadou',
            'email' => 'mamadou@gmail.com',
            'password' => bcrypt('Modou0202'),
        ],
        [
            'name' => 'Fatou',
            'email' => 'fatou@gmail.com',
            'password' => bcrypt('Fatou2025'),
        ],
        [
            'name' => 'Ousmane',
            'email' => 'ousmane@gmail.com',
            'password' => bcrypt('Ouz02025'),
        ],
        [
            'name' => 'Awa',
            'email' => 'awa@gmail.com',
            'password' => bcrypt('Eva3030'),
        ],
        [
            'name' => 'Cheikh',
            'email' => 'cheikh@gmail.com',
            'password' => bcrypt('CheikhDiatta02'),
        ],
        [
            'name' => 'Aida',
            'email' => 'aida@gmail.com',
            'password' => bcrypt('Aida2025'),
        ],
    ];

    User::insert($users);
}
}
