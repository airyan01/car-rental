<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        // Using DB::table to bypass truncate issues if they persist
        DB::table('cars')->delete();

        Car::create([
            'make' => 'Tesla',
            'model' => 'Model S',
            'year' => 2023,
            'license_plate' => 'TSLA-01',
            'daily_rate' => 120.00,
            'is_available' => true,
            'image_path' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80',
            'description' => 'Experience the future with this all-electric luxury sedan. Full self-driving capable and high performance.',
        ]);

        Car::create([
            'make' => 'BMW',
            'model' => 'M3 Competition',
            'year' => 2022,
            'license_plate' => 'BMW-M3',
            'daily_rate' => 150.00,
            'is_available' => true,
            'image_path' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=800&q=80',
            'description' => 'The ultimate driving machine. High performance, luxury interior, and a powerful engine.',
        ]);

        Car::create([
            'make' => 'Toyota',
            'model' => 'Land Cruiser',
            'year' => 2021,
            'license_plate' => 'LC-PRADO',
            'daily_rate' => 95.00,
            'is_available' => true,
            'image_path' => 'https://images.unsplash.com/photo-1594568284297-7c64464062b1?auto=format&fit=crop&w=800&q=80',
            'description' => 'Perfect for off-road adventures and long family trips. Reliable, spacious, and tough.',
        ]);

        Car::create([
            'make' => 'Audi',
            'model' => 'Q7',
            'year' => 2023,
            'license_plate' => 'AUDI-Q7',
            'daily_rate' => 110.00,
            'is_available' => true,
            'image_path' => 'https://images.unsplash.com/photo-1541443131876-44b03de101c5?auto=format&fit=crop&w=800&q=80',
            'description' => 'Luxurious 7-seater SUV. Advanced technology, smooth ride, and premium comfort.',
        ]);

        Car::create([
            'make' => 'Mercedes-Benz',
            'model' => 'G-Class',
            'year' => 2023,
            'license_plate' => 'G-WAGON',
            'daily_rate' => 250.00,
            'is_available' => true,
            'image_path' => 'https://images.unsplash.com/photo-1520031441872-265e4ff70366?auto=format&fit=crop&w=800&q=80',
            'description' => 'Iconic design and unparalleled performance. The G-Wagon is the ultimate statement of luxury and capability.',
        ]);

        Car::create([
            'make' => 'Porsche',
            'model' => '911 Carrera',
            'year' => 2023,
            'license_plate' => 'P-911',
            'daily_rate' => 300.00,
            'is_available' => true,
            'image_path' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
            'description' => 'Timeless design meets modern performance. The 911 is the gold standard for sports cars.',
        ]);
    }
}
