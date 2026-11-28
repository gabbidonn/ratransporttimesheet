<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'manager@ratransport.co.uk'],
            [
                'name' => 'Transport Manager',
                'password' => Hash::make('Password123!'),
                'role' => 'manager',
            ]
        );

        $driver = User::firstOrCreate(
            ['email' => 'david@ratransport.co.uk'],
            [
                'name' => 'David Richardson',
                'password' => Hash::make('Password123!'),
                'role' => 'driver',
            ]
        );

        $yearMonth = now()->format('Y-m');
        $sampleRows = [
            ['day' => '01', 'status' => 'working', 'start' => '07:00', 'finish' => '15:00', 'sm' => 246538, 'fm' => 246642, 'diesel' => 96,  'adblue' => null, 'loads' => 1],
            ['day' => '02', 'status' => 'working', 'start' => '07:00', 'finish' => '15:30', 'sm' => 246642, 'fm' => 246740, 'diesel' => 144, 'adblue' => null, 'loads' => 4],
            ['day' => '03', 'status' => 'working', 'start' => '07:00', 'finish' => '16:00', 'sm' => 246740, 'fm' => 246911, 'diesel' => 137, 'adblue' => 20,   'loads' => 3],
            ['day' => '04', 'status' => 'working', 'start' => '07:00', 'finish' => '16:30', 'sm' => 246911, 'fm' => 247071, 'diesel' => null,'adblue' => null, 'loads' => 3],
            ['day' => '07', 'status' => 'working', 'start' => '07:00', 'finish' => '16:30', 'sm' => 247071, 'fm' => 247188, 'diesel' => null,'adblue' => null, 'loads' => 4],
            ['day' => '08', 'status' => 'working', 'start' => '07:00', 'finish' => '17:00', 'sm' => 247188, 'fm' => 247334, 'diesel' => 170, 'adblue' => null, 'loads' => 2],
            ['day' => '17', 'status' => 'holiday', 'start' => null,    'finish' => null,    'sm' => null,   'fm' => null,   'diesel' => null,'adblue' => null, 'loads' => 0],
        ];

        foreach ($sampleRows as $row) {
            Shift::updateOrCreate(
                ['user_id' => $driver->id, 'date' => "{$yearMonth}-{$row['day']}"],
                [
                    'vehicle_reg' => 'RA02 TRA',
                    'plant' => 'Tamworth',
                    'status' => $row['status'],
                    'start_time' => $row['start'],
                    'finish_time' => $row['finish'],
                    'break_minutes' => 45,
                    'start_miles' => $row['sm'],
                    'finish_miles' => $row['fm'],
                    'diesel_litres' => $row['diesel'],
                    'adblue_litres' => $row['adblue'],
                    'loads' => $row['loads'],
                ]
            );
        }
    }
}
