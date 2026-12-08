<?php

use App\Models\Item;
use App\Models\User;

test('item is soft deleted not hard deleted', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $this->delete("/items/{$item->id}");

    // Item should still exist in database but with deleted_at set
    $this->assertSoftDeleted('items', ['id' => $item->id]);
});

test('deleted items do not appear in index', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    // Delete the item
    $this->delete("/items/{$item->id}");

    // Check index doesn't show it
    $this->get('/items')->assertInertia(fn ($page) => $page
        ->component('Items/Index')
        ->where('items.total', 0)
    );
});

test('admin can restore deleted item', function () {
    $admin = User::factory()->admin()->create();
    $petugas = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($petugas);

    // Delete item
    $this->delete("/items/{$item->id}");
    $this->assertSoftDeleted('items', ['id' => $item->id]);

    // Restore as admin
    $this->actingAs($admin);
    $this->post("/items/{$item->id}/restore");

    $this->assertDatabaseHas('items', ['id' => $item->id, 'deleted_at' => null]);
});

test('restore records history', function () {
    $admin = User::factory()->admin()->create();
    $petugas = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($petugas);

    // Delete item
    $this->delete("/items/{$item->id}");

    // Restore as admin
    $this->actingAs($admin);
    $this->post("/items/{$item->id}/restore");

    // Check history was recorded
    $this->assertDatabaseHas('item_histories', [
        'item_id' => $item->id,
        'field' => 'deleted_at',
        'user_id' => $admin->id,
    ]);
});

test('delete records history', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $this->delete("/items/{$item->id}");

    $this->assertDatabaseHas('item_histories', [
        'item_id' => $item->id,
        'field' => 'deleted_at',
        'user_id' => $user->id,
    ]);
});

test('update records history for changed fields', function () {
    $user = User::factory()->petugas()->create();
    $item = Item::factory()->create(['quantity' => 5]);
    $this->actingAs($user);

    $this->put("/items/{$item->id}", [
        'name' => $item->name,
        'category_id' => $item->category_id,
        'quantity' => 10,
    ]);

    $this->assertDatabaseHas('item_histories', [
        'item_id' => $item->id,
        'field' => 'quantity',
        'old_value' => 5,
        'new_value' => 10,
        'user_id' => $user->id,
    ]);
});
