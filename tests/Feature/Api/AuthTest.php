<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Hash;

it('can login and get token', function () {
    $user = User::factory()->create([
        'email' => 'test@mail.ru',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@mail.ru',
        'password' => 'password123',
    ]);

    $response->assertOk()
             ->assertJsonStructure(['token']);
});

it('can get user profile with token', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);

    $response = $this->getJson('/api/user');

    $response->assertOk()
             ->assertJsonPath('email', $user->email);
});

it('cannot get profile without token', function () {
    $response = $this->getJson('/api/user');

    $response->assertUnauthorized();
});