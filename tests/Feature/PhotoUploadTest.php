<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('item can be created without photo', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Item without photo',
        'category_id' => $category->id,
        'quantity' => 1,
    ]);

    $response->assertRedirect('/items');
    $this->assertDatabaseHas('items', ['name' => 'Item without photo', 'photo_path' => null]);
});

test('photo upload requires valid file', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Item with invalid photo',
        'category_id' => $category->id,
        'quantity' => 1,
        'photo' => UploadedFile::fake()->create('document.pdf', 100),
    ]);

    $response->assertSessionHasErrors('photo');
});

test('photo upload respects size limit', function () {
    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/items', [
        'name' => 'Item with large photo',
        'category_id' => $category->id,
        'quantity' => 1,
        'photo' => UploadedFile::fake()->create('photo.jpg', 3000), // 3000 KB > 2MB limit
    ]);

    // Should fail because 3000x3000 image will be larger than 2MB
    $response->assertSessionHasErrors('photo');
});

test('item can be updated with photo', function () {
    Storage::fake('public');

    $user = User::factory()->petugas()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create();
    $this->actingAs($user);

    $response = $this->post("/items/{$item->id}", [
        '_method' => 'put',
        'name' => 'Updated with photo',
        'category_id' => $category->id,
        'quantity' => 5,
        'photo' => UploadedFile::fake()->image('photo.jpg', 100, 100),
    ]);

    $response->assertRedirect('/items');
});
