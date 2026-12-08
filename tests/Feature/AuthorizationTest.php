<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;

test('admin can access backup page', function () {
    $user = User::factory()->admin()->create();
    $this->actingAs($user);

    $this->get('/backup')->assertStatus(200);
});

test('petugas can access backup page', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    $this->get('/backup')->assertStatus(200);
});

test('ketua_rt can access backup page', function () {
    $user = User::factory()->ketuaRt()->create();
    $this->actingAs($user);

    $this->get('/backup')->assertStatus(200);
});

test('petugas can create items', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Test',
        'category_id' => $category->id,
        'quantity' => 1,
    ]);

    $response->assertRedirect('/items');
});

test('ketua_rt can create items', function () {
    $user = User::factory()->ketuaRt()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Test',
        'category_id' => $category->id,
        'quantity' => 1,
    ]);

    $response->assertRedirect('/items');
});

test('ketua_rt can view items', function () {
    $user = User::factory()->ketuaRt()->create();
    $this->actingAs($user);

    $this->get('/items')->assertStatus(200);
});

test('ketua_rt can view item detail', function () {
    $user = User::factory()->ketuaRt()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $this->get("/items/{$item->id}")->assertStatus(200);
});

test('ketua_rt can edit items', function () {
    $user = User::factory()->ketuaRt()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $response = $this->put("/items/{$item->id}", [
        'name' => 'Updated',
        'category_id' => $item->category_id,
        'quantity' => 10,
    ]);

    $response->assertRedirect('/items');
});

test('ketua_rt can delete items', function () {
    $user = User::factory()->ketuaRt()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $response = $this->delete("/items/{$item->id}");

    $response->assertRedirect('/items');
});

test('admin can create backup', function () {
    $user = User::factory()->admin()->create();
    $this->actingAs($user);

    $response = $this->post('/backup');
    $response->assertStatus(302); // Redirects back with success/error message
});

test('petugas can create backup', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    $response = $this->post('/backup');
    $response->assertStatus(302);
});
