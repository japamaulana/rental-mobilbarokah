<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            [
                'car_id' => 1,
                'name' => 'Budi Santoso',
                'rating' => 5,
                'comment' => 'Mobilnya sangat bersih dan nyaman. Pelayanan juga sangat baik!',
            ],
            [
                'car_id' => 1,
                'name' => 'Siti Rahayu',
                'rating' => 4,
                'comment' => 'Innova nya bagus, sopir ramah. Harga terjangkau.',
            ],
            [
                'car_id' => 2,
                'name' => 'Ahmad Wijaya',
                'rating' => 5,
                'comment' => 'Xpander sangat nyaman untuk keluarga. AC dingin, suspensi empuk.',
            ],
            [
                'car_id' => 3,
                'name' => 'Dewi Lestari',
                'rating' => 4,
                'comment' => 'Xenia irit bensin, cocok untuk dalam kota. Tapi agak sempit untuk 7 orang.',
            ],
            [
                'car_id' => 4,
                'name' => 'Rudi Hartono',
                'rating' => 5,
                'comment' => 'Avanza 2019 masih prima. Mesin halus, bersih. Recommended!',
            ],
            [
                'car_id' => 5,
                'name' => 'Maya Sari',
                'rating' => 3,
                'comment' => 'Mobil oke tapi agak tua. Tapi masih layak pakai.',
            ],
            [
                'car_id' => 7,
                'name' => 'Doni Pratama',
                'rating' => 4,
                'comment' => 'Wuling Confero spacious, harga hemat. Bagus untuk keluarga besar.',
            ],
            [
                'car_id' => 8,
                'name' => 'Linda Kusuma',
                'rating' => 5,
                'comment' => 'Vios matik sangat nyaman, cocok untuk bisnis. Elegant dan premium.',
            ],
        ];

        $carIds = Car::pluck('id')->all();

        foreach ($reviews as $review) {
            if (in_array($review['car_id'], $carIds, true)) {
                Review::create($review + ['approved' => true]);
            }
        }
    }
}
