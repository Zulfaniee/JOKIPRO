<?php

namespace Database\Seeders;

use App\Models\Rank;
use Illuminate\Database\Seeder;

class RankSeeder extends Seeder
{
    /**
     * Seed data rank Mobile Legends
     */
    public function run(): void
    {
        $ranks = [
            ['name' => 'Warrior',          'price_per_star' => 3000,  'order_index' => 1],
            ['name' => 'Elite',            'price_per_star' => 4000,  'order_index' => 2],
            ['name' => 'Master',           'price_per_star' => 5000,  'order_index' => 3],
            ['name' => 'Grandmaster',      'price_per_star' => 7000,  'order_index' => 4],
            ['name' => 'Epic',             'price_per_star' => 10000, 'order_index' => 5],
            ['name' => 'Legend',           'price_per_star' => 15000, 'order_index' => 6],
            ['name' => 'Mythic',           'price_per_star' => 25000, 'order_index' => 7],
            ['name' => 'Mythical Honor',   'price_per_star' => 35000, 'order_index' => 8],
            ['name' => 'Mythical Immortal',   'price_per_star' => 75000, 'order_index' => 10],
        ];

        foreach ($ranks as $rank) {
            Rank::updateOrCreate(
                ['order_index' => $rank['order_index']],
                $rank
            );
        }
    }
}
