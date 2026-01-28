<?php

namespace Database\Seeders;

use App\Models\Timeslot;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TimeSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Timeslot::insert([
            ['start_time' => '07:00', 'end_time' => '09:00'],
            ['start_time' => '10:00', 'end_time' => '12:00'],
            ['start_time' => '13:00', 'end_time' => '15:00'],
            ['start_time' => '16:00', 'end_time' => '18:00'],
        ]);
    }
}
