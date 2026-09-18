<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            ['name' => 'Innova', 'year' => 2015, 'transmission' => 'Matik', 'price_per_day' => 500000, 'image' => 'inova.jpeg'],
            ['name' => 'Xpander', 'year' => 2018, 'transmission' => 'Manual', 'price_per_day' => 450000, 'image' => 'xpander.jpeg'],
            ['name' => 'Xenia', 'year' => 2021, 'transmission' => 'Manual', 'price_per_day' => 400000, 'image' => 'xenia.jpg'],
            ['name' => 'Avanza', 'year' => 2019, 'transmission' => 'Manual', 'price_per_day' => 400000, 'image' => 'avanza.jpeg'],
            ['name' => 'Avanza', 'year' => 2015, 'transmission' => 'Manual', 'price_per_day' => 400000, 'image' => 'avanza1.jpg'],
            ['name' => 'Avanza', 'year' => 2015, 'transmission' => 'Matik', 'price_per_day' => 400000, 'image' => 'avanza2.jpeg'],
            ['name' => 'Wuling Confero', 'year' => 2019, 'transmission' => 'Manual', 'price_per_day' => 350000, 'image' => 'confero.jpeg'],
            ['name' => 'Vios', 'year' => 2015, 'transmission' => 'Matik', 'price_per_day' => 400000, 'image' => 'vios.jpeg'],
            ['name' => 'Ayla', 'year' => 2018, 'transmission' => 'Matik', 'price_per_day' => 400000, 'image' => 'ayla.jpeg'],
            ['name' => 'Pickup', 'year' => 2017, 'transmission' => 'Manual', 'price_per_day' => 350000, 'image' => 'pickup.jpg'],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
