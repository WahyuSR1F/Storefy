<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;

test('guests are redirected to login', function () {
    $this->get('/items')->assertRedirect('/login');
});

test('petugas can view items index', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    $this->get('/items')->assertStatus(200);
});

test('ketua_rt can view items index', function () {
    $user = User::factory()->ketuaRt()->create();
    $this->actingAs($user);

    $this->get('/items')->assertStatus(200);
});

test('petugas can create item', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Test Item',
        'category_id' => $category->id,
        'quantity' => 5,
        'condition' => 'Baik',
        'location' => 'Gudang',
        'description' => 'Test description',
    ]);

    $response->assertRedirect('/items');
    $this->assertDatabaseHas('items', ['name' => 'Test Item']);
});

test('ketua_rt can create item', function () {
    $user = User::factory()->ketuaRt()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Test Item',
        'category_id' => $category->id,
        'quantity' => 5,
    ]);

    $response->assertRedirect('/items');
});

test('petugas can update item', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $response = $this->put("/items/{$item->id}", [
        'name' => 'Updated Name',
        'category_id' => $item->category_id,
        'quantity' => 10,
    ]);

    $response->assertRedirect('/items');
    $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Updated Name']);
});

test('petugas can delete item', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $response = $this->delete("/items/{$item->id}");

    $response->assertRedirect('/items');
    $this->assertSoftDeleted('items', ['id' => $item->id]);
});

test('item validation requires name', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'category_id' => $category->id,
        'quantity' => 5,
    ]);

    $response->assertSessionHasErrors('name');
});

test('item validation requires category', function () {
    $user = User::factory()->petugas()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Test Item',
        'quantity' => 5,
    ]);

    $response->assertSessionHasErrors('category_id');
});

test('item validation requires quantity', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Test Item',
        'category_id' => $category->id,
    ]);

    $response->assertSessionHasErrors('quantity');
});

test('item show page displays correctly', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $response = $this->get("/items/{$item->id}");
    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Items/Show')
        ->where('item.name', $item->name)
    );
});
