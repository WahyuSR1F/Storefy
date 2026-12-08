<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect('/login');
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get('/dashboard');
    $response->assertStatus(200);
});

test('dashboard displays correct statistics', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    // Create some items
    Category::factory()->count(3)->create();
    Item::factory()->count(10)->create();

    $response = $this->get('/dashboard');
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Dashboard')
        ->has('stats')
        ->where('stats.total_items', 10)
    );
});
