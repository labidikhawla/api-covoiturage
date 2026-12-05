<?php

namespace Tests\Feature;

use App\Models\Option;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrajetApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_paginated_trajets_with_iso_8601_dates(): void
    {
        $ville = Ville::factory()->create(['nom' => 'Tunis', 'slug' => 'tunis']);
        $user = User::factory()->create();
        Trajet::factory()->count(3)->create([
            'user_id' => $user->id,
            'ville_id' => $ville->id,
        ]);

        $response = $this->getJson('/api/trajets');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);

        $firstDate = $response->json('data.0.date_depart');
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', (string) $firstDate);
    }

    public function test_can_filter_trajets_accurately_by_ville_slug(): void
    {
        $sidiBouzid = Ville::factory()->create(['nom' => 'Sidi Bouzid', 'slug' => 'sidi-bouzid']);
        $sfax = Ville::factory()->create(['nom' => 'Sfax', 'slug' => 'sfax']);
        $user = User::factory()->create();

        Trajet::factory()->count(2)->create([
            'user_id' => $user->id,
            'ville_id' => $sidiBouzid->id,
        ]);

        Trajet::factory()->count(3)->create([
            'user_id' => $user->id,
            'ville_id' => $sfax->id,
        ]);

        $response = $this->getJson('/api/trajets?ville=sidi-bouzid');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
        $this->assertSame('sidi-bouzid', $response->json('data.0.ville.slug'));
    }

    public function test_returns_404_when_requesting_non_existent_trajet(): void
    {
        $this->getJson('/api/trajets/999999')->assertStatus(404);
    }

    public function test_guest_cannot_create_trajet_and_receives_401(): void
    {
        $ville = Ville::factory()->create();

        $this->postJson('/api/trajets', [
            'ville_id' => $ville->id,
            'destination' => 'Sousse',
            'date_depart' => now()->addDay()->toIso8601String(),
            'places_disponibles' => 3,
            'prix' => 15.50,
        ])->assertStatus(401);
    }

    public function test_authenticated_user_can_create_trajet_with_options_and_receives_201(): void
    {
        $user = User::factory()->create();
        $ville = Ville::factory()->create(['nom' => 'Tunis', 'slug' => 'tunis']);
        $opt1 = Option::factory()->create(['nom' => 'Climatisation', 'slug' => 'climatisation']);
        $opt2 = Option::factory()->create(['nom' => 'Musique', 'slug' => 'musique']);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/trajets', [
                'ville_id' => $ville->id,
                'destination' => 'Sfax',
                'date_depart' => now()->addDays(2)->toIso8601String(),
                'places_disponibles' => 3,
                'prix' => 22.00,
                'description' => 'Départ matinal',
                'climatisation' => true,
                'options' => [$opt1->id, $opt2->id],
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.destination', 'Sfax');

        $trajetId = $response->json('data.id');
        $this->assertDatabaseHas('trajets', [
            'id' => $trajetId,
            'user_id' => $user->id,
            'destination' => 'Sfax',
        ]);
        $this->assertDatabaseHas('option_trajet', [
            'trajet_id' => $trajetId,
            'option_id' => $opt1->id,
        ]);
    }

    public function test_non_owner_receives_403_when_trying_to_update_or_delete_another_users_trajet(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ville = Ville::factory()->create();

        $trajet = Trajet::factory()->create([
            'user_id' => $owner->id,
            'ville_id' => $ville->id,
        ]);

        $this->actingAs($otherUser, 'sanctum')
            ->putJson("/api/trajets/{$trajet->id}", [
                'destination' => 'Monastir',
            ])
            ->assertStatus(403);

        $this->actingAs($otherUser, 'sanctum')
            ->deleteJson("/api/trajets/{$trajet->id}")
            ->assertStatus(403);
    }

    public function test_owner_can_update_and_delete_their_own_trajet(): void
    {
        $owner = User::factory()->create();
        $ville = Ville::factory()->create();

        $trajet = Trajet::factory()->create([
            'user_id' => $owner->id,
            'ville_id' => $ville->id,
            'destination' => 'Tunis',
        ]);

        $this->actingAs($owner, 'sanctum')
            ->putJson("/api/trajets/{$trajet->id}", [
                'destination' => 'Bizerte',
            ])
            ->assertOk()
            ->assertJsonPath('data.destination', 'Bizerte');

        $this->actingAs($owner, 'sanctum')
            ->deleteJson("/api/trajets/{$trajet->id}")
            ->assertOk();

        $this->assertDatabaseMissing('trajets', ['id' => $trajet->id]);
    }

    public function test_validation_returns_422_on_invalid_trajet_payload(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/trajets', [
                'ville_id' => 999999,
                'places_disponibles' => 0,
            ])
            ->assertStatus(422);
    }
}