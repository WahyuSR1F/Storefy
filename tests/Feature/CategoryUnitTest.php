<?php

use App\Models\User;

test('ketua rt can view categories', function () {
    $user = User::factory()->create(['role' => 'ketua_rt']);
    $this->actingAs($user)->get('/categories')->assertOk();
});

test('ketua rt can view units', function () {
    $user = User::factory()->create(['role' => 'ketua_rt']);
    $this->actingAs($user)->get('/units')->assertOk();
});
