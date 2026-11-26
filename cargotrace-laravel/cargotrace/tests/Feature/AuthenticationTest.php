<?php

use App\Models\User;

test('a user can register and receives a token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Nina Customer',
        'email' => 'nina@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertCreated()->assertJsonStructure(['user', 'token']);
    $this->assertDatabaseHas('users', ['email' => 'nina@example.com', 'role' => 'customer']);
});

test('a user can login with valid credentials', function () {
    $user = User::factory()->create(['email' => 'valid@example.com']);

    $response = $this->postJson('/api/login', [
        'email' => 'valid@example.com',
        'password' => 'password',
    ]);

    $response->assertOk()->assertJsonStructure(['user', 'token']);
});

test('login fails with invalid credentials', function () {
    User::factory()->create(['email' => 'valid@example.com']);

    $response = $this->postJson('/api/login', [
        'email' => 'valid@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertUnprocessable();
});

test('protected endpoints reject unauthenticated requests', function () {
    $this->getJson('/api/shipments')->assertUnauthorized();
});

test('login page loads successfully without errors', function () {
    $this->get('/login')->assertOk();
});
