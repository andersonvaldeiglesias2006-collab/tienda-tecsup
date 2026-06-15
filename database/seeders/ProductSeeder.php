<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create(['name' => 'Kit ESP32 IoT',   'price' => 89.90]);
        Product::create(['name' => 'Sensor DHT22',    'price' => 15.50]);
        Product::create(['name' => 'Arduino Uno R3',  'price' => 45.00]);
    }
}