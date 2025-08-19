<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Exécute les seeds de la base de données.
     *
     * @return void
     */
    public function run()
{
    User::create([
        'name' => 'Administrateur',
        'email' => 'admin@beninvillespropres.bj',
        'password' => Hash::make('Admin@1234'),
        'email_verified_at' => now(),
    ]);

}
}