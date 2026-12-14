<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $tires = [
            [
                'sku' => 'GTR-ECO-1756514',
                'name' => 'GT Radial Champiro Eco 175/65 R14',
                'description' => 'Ban ramah lingkungan dan hemat bahan bakar. Cocok untuk LCGC seperti Agya/Ayla.',
                'unit_cost' => 485000,
                'minimum_stock' => 24,
            ],
            [
                'sku' => 'GTR-ECO-1856515',
                'name' => 'GT Radial Champiro Eco 185/65 R15',
                'description' => 'Ban harian dengan rolling resistance rendah untuk Avanza/Ertiga.',
                'unit_cost' => 550000,
                'minimum_stock' => 20,
            ],
            [
                'sku' => 'GTR-BXT-1857014',
                'name' => 'GT Radial Champiro BXT Plus 185/70 R14',
                'description' => 'Ban standar jarak tempuh tinggi, awet untuk pemakaian harian dalam kota.',
                'unit_cost' => 520000,
                'minimum_stock' => 16,
            ],
            [
                'sku' => 'GTR-GTX-1955015',
                'name' => 'GT Radial Champiro GTX Pro 195/50 R15',
                'description' => 'Ban performa tinggi (High Performance) dengan handling mantap dan desain sporty.',
                'unit_cost' => 715000,
                'minimum_stock' => 12,
            ],
            [
                'sku' => 'GTR-SX2-2055016',
                'name' => 'GT Radial Champiro SX2 205/50 R16',
                'description' => 'Ban semi-slick Extreme Performance, pilihan utama untuk balap touring dan drifting.',
                'unit_cost' => 1050000,
                'minimum_stock' => 8,
            ],
            [
                'sku' => 'GTR-SVR-2356018',
                'name' => 'GT Radial Savero SUV 235/60 R18',
                'description' => 'Ban khusus SUV untuk kenyamanan maksimal di jalan aspal.',
                'unit_cost' => 1150000,
                'minimum_stock' => 10,
            ],
            [
                'sku' => 'GTR-ATP-2357515',
                'name' => 'GT Radial Savero A/T Plus 235/75 R15',
                'description' => 'Ban All-Terrain tangguh untuk off-road ringan maupun jalan aspal.',
                'unit_cost' => 1250000,
                'minimum_stock' => 10,
            ],
        ];

        foreach ($tires as $tire) {
            Product::create($tire);
        }
    }
}