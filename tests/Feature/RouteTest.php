<?php

use App\Models\User;

test('authenticated user can get movies list', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/api/movie');

    $response->assertStatus(200);
});

test('authenticated user can get quotes list', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/api/quotes');

    $response->assertStatus(200);
});

test('unauthenticated user cannot get movies', function () {
    $response = $this->getJson('/api/movie');

    $response->assertStatus(401);
});
