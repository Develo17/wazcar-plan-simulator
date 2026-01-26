<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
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
        // Utilisateur::factory(10)->create();

        Utilisateur::factory()->create([
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'civilite' => 'M',
            'telephone' => '01234567',
            'profession' => 'Test',
            'entreprise' => 'Test Corp',
            'secteur' => 'Test',
            'poste' => 'Test',
            'anciennete' => 1,
            'revenu_mensuel' => 200000,
            'ville' => 'Libreville',
            'logement' => 'locataire',
            'type_vehicule' => 'SUV',
            'budget' => 5000000,
            'delai_achat' => '3 mois',
        ]);
    }
}
