<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemHistory;
use App\Models\User;

test('item has correct fillable attributes', function () {
    $item = Item::factory()->create();

    expect($item->name)->toBeString()
        ->and($item->category_id)->toBeInt()
        ->and($item->quantity)->toBeInt()
        ->and($item->user_id)->toBeInt();
});

test('item belongs to category', function () {
    $item = Item::factory()->create();

    expect($item->category)->toBeInstanceOf(Category::class);
});

test('item belongs to user', function () {
    $item = Item::factory()->create();

    expect($item->user)->toBeInstanceOf(User::class);
});

test('item has many histories', function () {
    $item = Item::factory()->create();
    ItemHistory::factory()->count(3)->create(['item_id' => $item->id]);

    expect($item->histories)->toHaveCount(3);
});

test('item uses soft deletes', function () {
    $item = Item::factory()->create();
    $itemId = $item->id;

    $item->delete();

    expect(Item::find($itemId))->toBeNull()
        ->and(Item::withTrashed()->find($itemId))->not->toBeNull()
        ->and(Item::onlyTrashed()->find($itemId))->not->toBeNull();
});

test('active scope filters deleted items', function () {
    $activeItem = Item::factory()->create();
    $deletedItem = Item::factory()->create();
    $deletedItem->delete();

    $activeItems = Item::active()->get();

    expect($activeItems)->toHaveCount(1)
        ->and($activeItems->first()->id)->toBe($activeItem->id);
});

test('search scope finds items by name', function () {
    Item::factory()->create(['name' => 'Kursi Kantor']);
    Item::factory()->create(['name' => 'Meja Belajar']);

    $results = Item::search('Kursi')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->name)->toBe('Kursi Kantor');
});

test('search scope is case insensitive', function () {
    Item::factory()->create(['name' => 'Kursi Kantor']);

    $results = Item::search('kursi')->get();

    expect($results)->toHaveCount(1);
});

test('item factory creates valid data', function () {
    $item = Item::factory()->create();

    expect($item->name)->not->toBeEmpty()
        ->and($item->quantity)->toBeGreaterThan(0)
        ->and($item->category_id)->not->toBeNull()
        ->and($item->user_id)->not->toBeNull();
});
