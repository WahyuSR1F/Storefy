<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Categories
    |--------------------------------------------------------------------------
    |
    | Default categories for inventory items.
    |
    */

    'categories' => [
        'furniture' => 'Furniture',
        'electronics' => 'Electronics',
        'tools' => 'Tools',
        'supplies' => 'Supplies',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Photo Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for photo uploads.
    |
    */

    'photo' => [
        'max_size' => 2 * 1024 * 1024, // 2MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for database backups.
    |
    */

    'backup' => [
        'path' => storage_path('app/public/backups'),
        'retention_days' => 7,
        'frequency' => 'daily',
        'retry_attempts' => 3,
    ],

    /*
    |--------------------------------------------------------------------------
    | Search Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for search functionality.
    |
    */

    'search' => [
        'per_page' => 20,
        'min_length' => 2,
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Trail Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for audit trail retention.
    |
    */

    'audit' => [
        'archive_after_months' => 12,
        'delete_after_months' => 36,
    ],

];
