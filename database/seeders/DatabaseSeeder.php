<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@ruangkita.test'], [
            'name' => 'Admin RuangKita',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'mahasiswa@ruangkita.test'], [
            'name' => 'Mahasiswa Demo',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $wifi = Facility::firstOrCreate(['name' => 'Wi-Fi'], ['description' => 'Akses internet kampus']);
        $board = Facility::firstOrCreate(['name' => 'Whiteboard'], ['description' => 'Papan tulis diskusi']);
        $projector = Facility::firstOrCreate(['name' => 'Proyektor'], ['description' => 'Perangkat presentasi']);
        $ac = Facility::firstOrCreate(['name' => 'AC'], ['description' => 'Pendingin ruangan']);

        $roomA = Room::firstOrCreate(['name' => 'Ruang Diskusi A'], [
            'location' => 'Gedung D, Lantai 2',
            'capacity' => 8,
            'description' => 'Ruang nyaman untuk diskusi kelompok kecil dan belajar bersama.',
            'is_active' => true,
        ]);
        $roomA->facilities()->sync([$wifi->id, $board->id, $projector->id, $ac->id]);

        $roomB = Room::firstOrCreate(['name' => 'Ruang Diskusi B'], [
            'location' => 'Gedung D, Lantai 3',
            'capacity' => 12,
            'description' => 'Ruang lebih luas untuk diskusi dan presentasi kelompok.',
            'is_active' => true,
        ]);
        $roomB->facilities()->sync([$wifi->id, $board->id, $ac->id]);

        Room::firstOrCreate(['name' => 'Ruang Kolaborasi C'], [
            'location' => 'Perpustakaan, Lantai 1',
            'capacity' => 6,
            'description' => 'Ruang kolaborasi untuk pengerjaan proyek dan brainstorming.',
            'is_active' => true,
        ])->facilities()->sync([$wifi->id, $board->id]);
    }
}
