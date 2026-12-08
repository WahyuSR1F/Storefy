<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;

test('search by name returns matching items', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    Item::factory()->create(['name' => 'Kursi Kantor']);
    Item::factory()->create(['name' => 'Meja Belajar']);
    Item::factory()->create(['name' => 'Lemari Arsip']);

    $response = $this->get('/items?search=Kursi');
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Items/Index')
        ->has('items.data', 1)
        ->where('items.data.0.name', 'Kursi Kantor')
    );
});

test('search is case insensitive', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    Item::factory()->create(['name' => 'Kursi Kantor']);

    $response = $this->get('/items?search=kursi');
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('items.data', 1));
});

test('search by category works', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    $furniture = Category::factory()->create(['name' => 'Furniture']);
    $electronics = Category::factory()->create(['name' => 'Electronics']);

    Item::factory()->count(3)->create(['category_id' => $furniture->id]);
    Item::factory()->count(2)->create(['category_id' => $electronics->id]);

    $response = $this->get("/items?category_id={$furniture->id}");
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('items.data', 3));
});

test('empty search returns all items', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    Item::factory()->count(5)->create();

    $response = $this->get('/items');
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('items.data', 5));
});

test('search with no results returns empty', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    Item::factory()->create(['name' => 'Kursi']);

    $response = $this->get('/items?search=TidakAda');
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('items.data', 0));
});

test('pagination works correctly', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    Item::factory()->count(50)->create();

    $response = $this->get('/items');
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->has('items.data', 20)
        ->where('items.total', 50)
        ->where('items.current_page', 1)
        ->where('items.last_page', 3)
    );
});
