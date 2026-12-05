<?php

use App\Models\Option;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can list paginated trajets with iso 8601 dates', function () {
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
    expect($firstDate)->toMatch('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/');
});

test('can filter trajets accurately by ville slug', function () {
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
    expect($response->json('data'))->toHaveCount(2);
    expect($response->json('data.0.ville.slug'))->toBe('sidi-bouzid');
});

test('returns 404 when requesting non-existent trajet', function () {
    $this->getJson('/api/trajets/999999')->assertStatus(404);
});

test('guest cannot create trajet and receives 401', function () {
    $ville = Ville::factory()->create();

    $this->postJson('/api/trajets', [
        'ville_id' => $ville->id,
        'destination' => 'Sousse',
        'date_depart' => now()->addDay()->toIso8601String(),
        'places_disponibles' => 3,
        'prix' => 15.50,
    ])->assertStatus(401);
});

test('authenticated user can create trajet with options and receives 201', function () {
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
});

test('non-owner receives 403 when trying to update or delete another users trajet', function () {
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
});

test('owner can update and delete their own trajet', function () {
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
});

test('validation returns 422 on invalid trajet payload', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/trajets', [
            'ville_id' => 999999,
            'places_disponibles' => 0,
        ])
        ->assertStatus(422);
});