<?php

namespace Tests\Feature;

use App\Models\Option;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CovoiturageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registers_a_user_and_returns_a_sanctum_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Khawla Labidi',
            'email' => 'khawla@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => ['id', 'name', 'email'],
                'token',
            ]);
    }

    public function test_creates_a_trajet_with_relations_when_authenticated(): void
    {
        $user = User::factory()->create();
        $ville = Ville::create([
            'nom' => 'Sidi Bouzid',
            'gouvernorat' => 'Sidi Bouzid',
        ]);
        $option = Option::create([
            'nom' => 'Climatisation',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/trajets', [
                'ville_id' => $ville->id,
                'destination' => 'Tunis',
                'date_depart' => '2026-12-10 08:00:00',
                'places_disponibles' => 3,
                'prix' => 25.50,
                'description' => 'Départ matinal',
                'climatisation' => true,
                'options' => [$option->id],
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.destination', 'Tunis')
            ->assertJsonPath('data.places_disponibles', 3);

        $this->assertDatabaseHas('trajets', [
            'destination' => 'Tunis',
            'user_id' => $user->id,
            'ville_id' => $ville->id,
        ]);
    }

    public function test_rejects_invalid_trajet_data_with_422(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/trajets', [
                'places_disponibles' => 0,
                'prix' => -5,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['ville_id', 'destination', 'date_depart', 'places_disponibles', 'prix', 'climatisation']);
    }

    public function test_lists_trajets_and_prevents_unauthorized_update(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $ville = Ville::create([
            'nom' => 'Sfax',
            'gouvernorat' => 'Sfax',
        ]);

        $trajet = Trajet::create([
            'user_id' => $owner->id,
            'ville_id' => $ville->id,
            'destination' => 'Sousse',
            'date_depart' => '2026-12-12 09:30:00',
            'places_disponibles' => 2,
            'prix' => 15.00,
            'description' => null,
            'climatisation' => false,
        ]);

        $this->getJson('/api/trajets')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->actingAs($other, 'sanctum')
            ->putJson("/api/trajets/{$trajet->id}", [
                'destination' => 'Monastir',
            ])
            ->assertStatus(403);
    }
}