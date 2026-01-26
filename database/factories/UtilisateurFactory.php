<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Utilisateur>
 */
class UtilisateurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'civilite' => $this->faker->randomElement(['M', 'Mme']),
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'telephone' => $this->faker->numerify('########'),
            'profession' => $this->faker->jobTitle(),
            'entreprise' => $this->faker->company(),
            'secteur' => $this->faker->word(),
            'poste' => $this->faker->jobTitle(),
            'anciennete' => $this->faker->numberBetween(1, 20),
            'revenu_mensuel' => $this->faker->numberBetween(150000, 1000000),
            'ville' => $this->faker->city(),
            'quartier' => $this->faker->word(),
            'logement' => $this->faker->randomElement(['proprietaire', 'locataire', 'chez_parents']),
            'type_vehicule' => $this->faker->randomElement(['SUV', 'Berline', 'Citadine', '4x4']),
            'budget' => $this->faker->numberBetween(3000000, 20000000),
            'delai_achat' => $this->faker->randomElement(['1 mois', '3 mois', '6 mois', '1 an']),
        ];
    }
}
