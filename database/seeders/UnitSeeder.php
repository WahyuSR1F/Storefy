<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['unit', 'pak', 'set', 'buah', 'box'] as $name) {
            Unit::query()->firstOrCreate(['name' => $name]);
        }
    }
}
