<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama (kalau ada)
        RoomType::truncate();

        // Insert data baru
        RoomType::create(['name' => 'Standar', 'price' => 500000]);
        RoomType::create(['name' => 'Deluxe', 'price' => 850000]);
        RoomType::create(['name' => 'Family', 'price' => 1200000]);
    }
}
