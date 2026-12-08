<?php

namespace Database\Seeders;

use App\Models\UnitType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@balehaven.com')],
            ['name' => 'Admin Bale Haven', 'password' => env('ADMIN_PASSWORD') ?: bin2hex(random_bytes(8)), 'role' => 'super_admin', 'is_active' => true],
        );

        // Data dari materi marketing Bale Haven; wajib dicocokkan dengan price list resmi sebelum tayang.
        $M = 1_000_000;
        $units = [
            ['Studio A', 'Studio', 22.5, 'unit-studio-a.jpg', 0, 0,
                [['Lt 2', 890 * $M, 2, 2], ['Lt 3', 912 * $M, 2, 2], ['Lt 5', 912 * $M, 1, 1]],
                [65 => 55 * $M, 75 => 66 * $M, 80 => 71 * $M, 85 => 76 * $M]],
            ['Studio B', 'Studio', 30, 'unit-studio-b.jpg', 0, 3,
                [['Lt 2', 1074 * $M, 10, 10], ['Lt 3', 1086 * $M, 10, 7], ['Lt 5', 1098 * $M, 1, 1]],
                [65 => 76 * $M, 75 => 90 * $M, 80 => 97 * $M, 85 => 104 * $M]],
            ['1 Bedroom', '1 Bedroom', 52.5, 'unit-1br-525.jpg', 0, 0,
                [['Lt 5', 1620 * $M, 1, 1]],
                [65 => 106 * $M, 75 => 127 * $M, 80 => 137 * $M, 85 => 148 * $M]],
            ['1 Bedroom', '1 Bedroom', 60, 'unit-1br-60.jpg', 1, 0,
                [['Lt 5', 2100 * $M, 4, 3]],
                []],
        ];

        foreach ($units as $i => [$name, $cat, $size, $img, $booked, $contracted, $floors, $roi]) {
            $fl = array_map(fn ($f) => ['floor' => $f[0], 'price' => $f[1], 'total' => $f[2], 'remaining' => $f[3]], $floors);
            $prices = array_column($fl, 'price');
            UnitType::firstOrCreate(['name' => $name, 'size' => $size], [
                'category' => $cat, 'price_from' => min($prices), 'price_to' => max($prices) > min($prices) ? max($prices) : null,
                'total_units' => array_sum(array_column($fl, 'total')), 'booked_units' => $booked, 'contracted_units' => $contracted,
                'floors' => $fl, 'roi' => $roi, 'images' => ['uploads/site/'.$img], 'sort' => $i, 'is_published' => true,
            ]);
        }
    }
}
