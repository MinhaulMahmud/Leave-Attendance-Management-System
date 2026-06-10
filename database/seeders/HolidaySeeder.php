<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        Holiday::truncate();

        $start = Carbon::parse('2026-01-01');
        $end = Carbon::parse('2026-12-31');
        $holidays = [];

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dayOfWeek = $date->dayOfWeek; // Carbon: 5=Friday, 6=Saturday
            if ($dayOfWeek === 5) {
                $holidays[] = [
                    'name' => 'Weekend - Friday',
                    'date' => $date->toDateString(),
                    'is_recurring' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            } elseif ($dayOfWeek === 6) {
                $holidays[] = [
                    'name' => 'Weekend - Saturday',
                    'date' => $date->toDateString(),
                    'is_recurring' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        Holiday::insert($holidays);
    }
}
