<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CourtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Court::insert([
            ['name' => 'Court A'],
            ['name' => 'Court B'],
            ['name' => 'Court C'],
            ['name' => 'Private Studio'],
        ]);
    }
}
