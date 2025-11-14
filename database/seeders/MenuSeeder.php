<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'namamenu' => 'Nasi Goreng Spesial',
                'harga' => 25000,
            ],
            [
                'namamenu' => 'Ayam Bakar Madu',
                'harga' => 35000,
            ],
            [
                'namamenu' => 'Soto Ayam',
                'harga' => 20000,
            ],
            [
                'namamenu' => 'Gado-gado',
                'harga' => 18000,
            ],
            [
                'namamenu' => 'Es Teh Manis',
                'harga' => 8000,
            ],
            [
                'namamenu' => 'Jus Alpukat',
                'harga' => 12000,
            ],
            [
                'namamenu' => 'Rendang Daging',
                'harga' => 40000,
            ],
            [
                'namamenu' => 'Mie Ayam Bakso',
                'harga' => 22000,
            ],
        ];

        foreach ($menus as $menu) {
            menu::create($menu);
        }
    }
}











