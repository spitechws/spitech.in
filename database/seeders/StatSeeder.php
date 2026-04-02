<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stats = [
            [
                'title' => 'Years Experience',
                'value' => 12,
                'icon' => 'fa-award',
                'order' => 0,
                'is_active' => true,
            ],
            [
                'title' => 'Happy Clients',
                'value' => 1000,
                'icon' => 'fa-users',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Team Members',
                'value' => 30,
                'icon' => 'fa-user-tie',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Awards Won',
                'value' => 300,
                'icon' => 'fa-trophy',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Industries',
                'value' => 50,
                'icon' => 'fa-industry',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($stats as $stat) {
            Stat::create($stat);
        }
    }
}
