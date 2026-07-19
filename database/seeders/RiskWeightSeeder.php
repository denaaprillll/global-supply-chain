<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RiskWeightSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the risk_weights table with default indicator weights.
     * Total weight = 100%.
     */
    public function run(): void
    {
        $weights = [
            [
                'factor_name' => 'Economy',
                'factor_code' => 'economy',
                'weight'      => 15.00,
                'max_score'   => 100.00,
                'description' => 'GDP growth, trade balance, and general economic health.',
                'is_active'   => true,
            ],
            [
                'factor_name' => 'Inflation',
                'factor_code' => 'inflation',
                'weight'      => 10.00,
                'max_score'   => 100.00,
                'description' => 'Consumer price index and inflation rate volatility.',
                'is_active'   => true,
            ],
            [
                'factor_name' => 'Currency',
                'factor_code' => 'currency',
                'weight'      => 20.00,
                'max_score'   => 100.00,
                'description' => 'Exchange rate stability against USD.',
                'is_active'   => true,
            ],
            [
                'factor_name' => 'Weather',
                'factor_code' => 'weather',
                'weight'      => 15.00,
                'max_score'   => 100.00,
                'description' => 'Storm risk, extreme precipitation, and wind speed.',
                'is_active'   => true,
            ],
            [
                'factor_name' => 'Disaster',
                'factor_code' => 'disaster',
                'weight'      => 20.00,
                'max_score'   => 100.00,
                'description' => 'Earthquake magnitude, depth, and tsunami risk.',
                'is_active'   => true,
            ],
            [
                'factor_name' => 'Political',
                'factor_code' => 'political',
                'weight'      => 10.00,
                'max_score'   => 100.00,
                'description' => 'Geopolitical stability derived from news sentiment.',
                'is_active'   => true,
            ],
            [
                'factor_name' => 'Port',
                'factor_code' => 'port',
                'weight'      => 10.00,
                'max_score'   => 100.00,
                'description' => 'Port congestion, delays, and operational disruptions.',
                'is_active'   => true,
            ],
        ];

        foreach ($weights as $weight) {
            DB::table('risk_weights')->updateOrInsert(
                ['factor_code' => $weight['factor_code']],
                array_merge($weight, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
