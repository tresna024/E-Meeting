<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Ruang Rapat A',
                'capacity' => 10,
                'location' => 'Lantai 1',
                'description' => 'Ruang rapat internal.',
                'facilities' => 'AC, Wi-Fi, Whiteboard',
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Rapat B',
                'capacity' => 20,
                'location' => 'Lantai 2',
                'description' => 'Ruang rapat koordinasi.',
                'facilities' => 'AC, Wi-Fi, Proyektor',
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Rapat Utama',
                'capacity' => 50,
                'location' => 'Lantai 3',
                'description' => 'Ruang rapat utama perusahaan.',
                'facilities' => 'AC, Wi-Fi, Smart TV, Sound System',
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(
                [
                    'name' => $room['name'],
                    'location' => $room['location'],
                ],
                $room
            );
        }
    }
}
