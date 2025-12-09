<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $income = ['Gaji', 'Bonus', 'Investasi', 'Lainnya'];
        $expense = ['Makan', 'Transport', 'Tagihan', 'Belanja', 'Hiburan', 'Lainnya'];

        foreach ($income as $name) {
            Category::firstOrCreate(['name' => $name, 'type' => 'income']);
        }

        foreach ($expense as $name) {
            Category::firstOrCreate(['name' => $name, 'type' => 'expense']);
        }
    }
}
