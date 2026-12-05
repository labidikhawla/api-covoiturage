<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::factory()->create([
            'name' => 'Khawla Conductrice',
            'email' => 'khawla@covoiturage.tn',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::factory()->create([
            'name' => 'Ahmed Conducteur',
            'email' => 'ahmed@covoiturage.tn',
            'password' => Hash::make('password'),
        ]);

        $villes = collect([
            Ville::create(['nom' => 'Sidi Bouzid', 'slug' => 'sidi-bouzid', 'gouvernorat' => 'Sidi Bouzid']),
            Ville::create(['nom' => 'Tunis', 'slug' => 'tunis', 'gouvernorat' => 'Tunis']),
            Ville::create(['nom' => 'Sfax', 'slug' => 'sfax', 'gouvernorat' => 'Sfax']),
        ]);

        $options = collect([
            Option::create(['nom' => 'Climatisation', 'slug' => 'climatisation']),
            Option::create(['nom' => 'Bagages autorisés', 'slug' => 'bagages-autorises']),
            Option::create(['nom' => 'Non-fumeur', 'slug' => 'non-fumeur']),
            Option::create(['nom' => 'Animaux acceptés', 'slug' => 'animaux-acceptes']),
            Option::create(['nom' => 'Musique', 'slug' => 'musique']),
        ]);

        $users = collect([$user1, $user2]);

        Trajet::factory()
            ->count(20)
            ->disponible()
            ->recycle($users)
            ->recycle($villes)
            ->create()
            ->each(function (Trajet $trajet) use ($options) {
                $trajet->options()->attach(
                    $options->random(rand(1, 3))->pluck('id')->toArray()
                );
            });
    }
}