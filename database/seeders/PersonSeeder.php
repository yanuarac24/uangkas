<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Person;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Andi',
            'Budi',
            'Citra',
            'Dewi',
            'Eko',
            'Fajar',
            'Gita',
            'Hari',
            'Intan',
            'Joko',
        ];

        foreach ($names as $name) {
            Person::firstOrCreate(['name' => $name]);
        }
    }
}
