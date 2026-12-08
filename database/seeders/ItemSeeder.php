<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $petugas = User::where('email', 'petugas@example.com')->first();

        if (! $petugas) {
            return;
        }

        $categories = Category::all();

        if ($categories->isEmpty()) {
            return;
        }

        // Sample items for each category
        $items = [
            'Furniture' => [
                ['name' => 'Kursi Plastik', 'quantity' => 20, 'condition' => 'Baik', 'location' => 'Ruang Tamu'],
                ['name' => 'Meja Tulis', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Lemari Arsip', 'quantity' => 2, 'condition' => 'Kurang Baik', 'location' => 'Gudang'],
                ['name' => 'Sofa 3 Seater', 'quantity' => 1, 'condition' => 'Baik', 'location' => 'Ruang Tamu'],
                ['name' => 'Rak Buku', 'quantity' => 3, 'condition' => 'Baik', 'location' => 'Ruang Kelas'],
                ['name' => 'Kursi Kantor', 'quantity' => 4, 'condition' => 'Kurang Baik', 'location' => 'Kantor'],
                ['name' => 'Meja Rapat', 'quantity' => 1, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Lemari Pakaian', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Tempat Sampah', 'quantity' => 6, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Kursi Lipat', 'quantity' => 10, 'condition' => 'Baik', 'location' => 'Gudang'],
            ],
            'Electronics' => [
                ['name' => 'TV 55 inch', 'quantity' => 1, 'condition' => 'Baik', 'location' => 'Ruang Tamu'],
                ['name' => 'Proyektor', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Ruang Kelas'],
                ['name' => 'Laptop', 'quantity' => 3, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Printer', 'quantity' => 2, 'condition' => 'Kurang Baik', 'location' => 'Kantor'],
                ['name' => 'Speaker Aktif', 'quantity' => 4, 'condition' => 'Baik', 'location' => 'Ruang Kelas'],
                ['name' => 'Kipas Angin', 'quantity' => 6, 'condition' => 'Baik', 'location' => 'Ruang Tamu'],
                ['name' => 'Lampu LED', 'quantity' => 20, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Stop Kontak', 'quantity' => 15, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Charger HP', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Extension Cord', 'quantity' => 8, 'condition' => 'Baik', 'location' => 'Kantor'],
            ],
            'Tools' => [
                ['name' => 'Palu', 'quantity' => 3, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Obeng Set', 'quantity' => 4, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Tang', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Gergaji', 'quantity' => 2, 'condition' => 'Kurang Baik', 'location' => 'Gudang'],
                ['name' => 'Linggis', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Sekop', 'quantity' => 3, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Sapu', 'quantity' => 10, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Ember', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Kunci Pas', 'quantity' => 6, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Meteran', 'quantity' => 3, 'condition' => 'Baik', 'location' => 'Gudang'],
            ],
            'Supplies' => [
                ['name' => 'Kertas A4', 'quantity' => 100, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Pulpen', 'quantity' => 50, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Spidol', 'quantity' => 20, 'condition' => 'Baik', 'location' => 'Ruang Kelas'],
                ['name' => 'Kertas HVS', 'quantity' => 200, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Map Plastik', 'quantity' => 30, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Amplop', 'quantity' => 40, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Baterai AA', 'quantity' => 24, 'condition' => 'Baik', 'location' => 'Kantor'],
                ['name' => 'Tisu', 'quantity' => 15, 'condition' => 'Baik', 'location' => 'Ruang Tamu'],
                ['name' => 'Sabun Cuci', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Lap Kain', 'quantity' => 10, 'condition' => 'Baik', 'location' => 'Gudang'],
            ],
            'Other' => [
                ['name' => 'Bendera RT', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Papan Pengumuman', 'quantity' => 1, 'condition' => 'Kurang Baik', 'location' => 'Halaman'],
                ['name' => 'Kursi Lipat', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Tenda', 'quantity' => 2, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Kabel Listrik', 'quantity' => 10, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Pipa Air', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Batu Bata', 'quantity' => 100, 'condition' => 'Baik', 'location' => 'Halaman'],
                ['name' => 'Semen', 'quantity' => 10, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Cat Tembok', 'quantity' => 5, 'condition' => 'Baik', 'location' => 'Gudang'],
                ['name' => 'Paku', 'quantity' => 50, 'condition' => 'Baik', 'location' => 'Gudang'],
            ],
        ];

        foreach ($items as $categoryName => $categoryItems) {
            $category = $categories->where('name', $categoryName)->first();

            if (! $category) {
                continue;
            }

            foreach ($categoryItems as $itemData) {
                Item::firstOrCreate(
                    ['name' => $itemData['name'], 'category_id' => $category->id],
                    array_merge($itemData, [
                        'user_id' => $petugas->id,
                        'category_id' => $category->id,
                        'description' => "Barang inventaris {$itemData['name']} untuk keperluan RT",
                    ])
                );
            }
        }
    }
}
