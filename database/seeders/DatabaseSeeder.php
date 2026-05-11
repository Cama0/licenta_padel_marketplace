<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder principal - creeaza DOAR contul de admin pentru prima conectare.
 *
 * Toate celelalte date (branduri, categorii, produse, rachete, criterii de evaluare)
 * trebuie introduse manual din panoul de administrare la /admin.
 *
 * Daca vrei sa populezi baza de date cu date demo (pentru testare/prezentare):
 *     php artisan db:seed --class=DemoDataSeeder
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cream contul de admin doar daca nu exista deja (idempotent)
        User::firstOrCreate(
            ['email' => 'admin@padel.ro'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );
    }
}
