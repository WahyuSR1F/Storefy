<?php

use App\Models\User;
use App\Services\BackupService;

test('backup service can create backup', function () {
    $service = app(BackupService::class);
    $filename = $service->createBackup();

    expect($filename)->not->toBeNull()
        ->and(str_starts_with($filename, 'backup_'))->toBeTrue()
        ->and(str_ends_with($filename, '.sql'))->toBeTrue();
});

test('backup service returns list of backups', function () {
    $service = app(BackupService::class);

    // Create a backup first
    $service->createBackup();

    $backups = $service->getBackups();

    expect($backups)->not->toBeEmpty()
        ->and($backups[0])->toHaveKeys(['filename', 'path', 'size', 'created_at']);
});

test('backup service can get specific backup', function () {
    $service = app(BackupService::class);
    $filename = $service->createBackup();

    $filepath = $service->getBackup($filename);

    expect($filepath)->not->toBeNull()
        ->and(file_exists($filepath))->toBeTrue();
});

test('backup service returns null for non-existent backup', function () {
    $service = app(BackupService::class);

    $filepath = $service->getBackup('non-existent.sql');

    expect($filepath)->toBeNull();
});

test('backup service can delete backup', function () {
    $service = app(BackupService::class);
    $filename = $service->createBackup();

    $result = $service->deleteBackup($filename);

    expect($result)->toBeTrue()
        ->and($service->getBackup($filename))->toBeNull();
});

test('backup content contains SQL', function () {
    $service = app(BackupService::class);
    $filename = $service->createBackup();
    $filepath = $service->getBackup($filename);

    $content = file_get_contents($filepath);

    expect($content)->toContain('-- Database Backup')
        ->and($content)->toContain('CREATE TABLE');
});

test('admin can access backup page', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $this->get('/backup')->assertStatus(200);
});

test('petugas can access backup page', function () {
    $petugas = User::factory()->petugas()->create();
    $this->actingAs($petugas);

    $this->get('/backup')->assertStatus(200);
});

test('admin can create backup via web', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $response = $this->post('/backup');

    $response->assertStatus(302);
    $response->assertSessionHas('success');
});

test('backup verify command works', function () {
    $service = app(BackupService::class);
    $service->createBackup();

    $this->artisan('backup:verify')
        ->assertSuccessful();
});
