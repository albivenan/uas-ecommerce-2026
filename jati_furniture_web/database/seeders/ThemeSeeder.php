<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $themes = [
            [
                'name' => 'Nordic Minimalist (Premium)',
                'primary_color' => '#9B8272', // Warm Taupe
                'secondary_color' => '#2C3E50', // Navy Slate
                'is_active' => true, // Jadikan tema utama yang aktif
            ],
            [
                'name' => 'Modern Luxury (Premium)',
                'primary_color' => '#C5A880', // Muted Champagne Gold
                'secondary_color' => '#1A1D20', // Onyx Black
                'is_active' => false,
            ],
            [
                'name' => 'Earthy Japandi (Premium)',
                'primary_color' => '#7E8A78', // Sage Green
                'secondary_color' => '#3E3A39', // Warm Charcoal
                'is_active' => false,
            ],
            [
                'name' => 'Jati Classic (Bawaan)',
                'primary_color' => '#801030', // Jati Red / Maroon
                'secondary_color' => '#1a1a1a', // Charcoal Black
                'is_active' => false,
            ]
        ];

        // Nonaktifkan semua tema dulu agar tidak ada bentrok is_active
        DB::table('themes')->update(['is_active' => false]);

        foreach ($themes as $theme) {
            Theme::updateOrCreate(
                ['name' => $theme['name']], // Gunakan nama sebagai acuan
                [
                    'primary_color' => $theme['primary_color'],
                    'secondary_color' => $theme['secondary_color'],
                    'is_active' => $theme['is_active']
                ]
            );
        }
    }
}
