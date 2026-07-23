<?php

namespace Database\Seeders;

use App\Models\PositiveWord;
use App\Models\NegativeWord;
use Illuminate\Database\Seeder;

class SentimentWordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Positive Words - Supply Chain & Economic Context
        $positiveWords = [
            // Economic Growth
            'growth' => ['weight' => 1.5, 'category' => 'economy'],
            'increase' => ['weight' => 1.2, 'category' => 'economy'],
            'profit' => ['weight' => 1.5, 'category' => 'economy'],
            'stable' => ['weight' => 1.3, 'category' => 'economy'],
            'improve' => ['weight' => 1.4, 'category' => 'economy'],
            'boost' => ['weight' => 1.4, 'category' => 'economy'],
            'expand' => ['weight' => 1.3, 'category' => 'economy'],
            'recovery' => ['weight' => 1.5, 'category' => 'economy'],
            'strong' => ['weight' => 1.2, 'category' => 'economy'],
            'positive' => ['weight' => 1.1, 'category' => 'general'],
            
            // Supply Chain & Trade
            'efficient' => ['weight' => 1.4, 'category' => 'supply_chain'],
            'smooth' => ['weight' => 1.3, 'category' => 'supply_chain'],
            'reliable' => ['weight' => 1.3, 'category' => 'supply_chain'],
            'optimize' => ['weight' => 1.2, 'category' => 'supply_chain'],
            'streamline' => ['weight' => 1.3, 'category' => 'supply_chain'],
            'export' => ['weight' => 1.1, 'category' => 'trade'],
            'import' => ['weight' => 1.0, 'category' => 'trade'],
            'trade' => ['weight' => 1.1, 'category' => 'trade'],
            'delivery' => ['weight' => 1.0, 'category' => 'logistics'],
            'transport' => ['weight' => 1.0, 'category' => 'logistics'],
            
            // Investment & Development
            'invest' => ['weight' => 1.3, 'category' => 'investment'],
            'investment' => ['weight' => 1.3, 'category' => 'investment'],
            'develop' => ['weight' => 1.2, 'category' => 'development'],
            'development' => ['weight' => 1.2, 'category' => 'development'],
            'innovation' => ['weight' => 1.4, 'category' => 'development'],
            'modernize' => ['weight' => 1.3, 'category' => 'development'],
            'upgrade' => ['weight' => 1.2, 'category' => 'development'],
            
            // Market & Performance
            'success' => ['weight' => 1.4, 'category' => 'performance'],
            'achieve' => ['weight' => 1.2, 'category' => 'performance'],
            'exceed' => ['weight' => 1.3, 'category' => 'performance'],
            'outperform' => ['weight' => 1.4, 'category' => 'performance'],
            'profitable' => ['weight' => 1.5, 'category' => 'performance'],
            'gain' => ['weight' => 1.2, 'category' => 'performance'],
            'rise' => ['weight' => 1.1, 'category' => 'performance'],
            
            // Weather & Conditions
            'clear' => ['weight' => 1.1, 'category' => 'weather'],
            'calm' => ['weight' => 1.1, 'category' => 'weather'],
            'sunny' => ['weight' => 1.1, 'category' => 'weather'],
            'favorable' => ['weight' => 1.2, 'category' => 'weather'],
            
            // General Positive
            'good' => ['weight' => 1.0, 'category' => 'general'],
            'excellent' => ['weight' => 1.3, 'category' => 'general'],
            'outstanding' => ['weight' => 1.4, 'category' => 'general'],
            'superior' => ['weight' => 1.3, 'category' => 'general'],
            'better' => ['weight' => 1.1, 'category' => 'general'],
            'best' => ['weight' => 1.2, 'category' => 'general'],
        ];

        // Negative Words - Supply Chain & Economic Context
        $negativeWords = [
            // Economic Crisis
            'war' => ['weight' => 2.0, 'category' => 'conflict'],
            'crisis' => ['weight' => 1.8, 'category' => 'economy'],
            'inflation' => ['weight' => 1.6, 'category' => 'economy'],
            'recession' => ['weight' => 1.8, 'category' => 'economy'],
            'decline' => ['weight' => 1.4, 'category' => 'economy'],
            'decrease' => ['weight' => 1.2, 'category' => 'economy'],
            'loss' => ['weight' => 1.3, 'category' => 'economy'],
            'deficit' => ['weight' => 1.4, 'category' => 'economy'],
            'collapse' => ['weight' => 1.9, 'category' => 'economy'],
            'fail' => ['weight' => 1.5, 'category' => 'economy'],
            
            // Supply Chain Disruptions
            'delay' => ['weight' => 1.3, 'category' => 'supply_chain'],
            'shortage' => ['weight' => 1.5, 'category' => 'supply_chain'],
            'disruption' => ['weight' => 1.6, 'category' => 'supply_chain'],
            'bottleneck' => ['weight' => 1.4, 'category' => 'supply_chain'],
            'congestion' => ['weight' => 1.3, 'category' => 'supply_chain'],
            'blockage' => ['weight' => 1.4, 'category' => 'supply_chain'],
            'stuck' => ['weight' => 1.2, 'category' => 'supply_chain'],
            'halt' => ['weight' => 1.5, 'category' => 'supply_chain'],
            'stop' => ['weight' => 1.2, 'category' => 'supply_chain'],
            'suspend' => ['weight' => 1.3, 'category' => 'supply_chain'],
            
            // Natural Disasters & Weather
            'disaster' => ['weight' => 1.7, 'category' => 'disaster'],
            'earthquake' => ['weight' => 1.6, 'category' => 'disaster'],
            'tsunami' => ['weight' => 1.8, 'category' => 'disaster'],
            'flood' => ['weight' => 1.5, 'category' => 'disaster'],
            'hurricane' => ['weight' => 1.6, 'category' => 'weather'],
            'typhoon' => ['weight' => 1.6, 'category' => 'weather'],
            'storm' => ['weight' => 1.3, 'category' => 'weather'],
            'cyclone' => ['weight' => 1.5, 'category' => 'weather'],
            'drought' => ['weight' => 1.4, 'category' => 'weather'],
            
            // Trade & Market Issues
            'sanction' => ['weight' => 1.6, 'category' => 'trade'],
            'tariff' => ['weight' => 1.3, 'category' => 'trade'],
            'embargo' => ['weight' => 1.7, 'category' => 'trade'],
            'ban' => ['weight' => 1.4, 'category' => 'trade'],
            'restriction' => ['weight' => 1.3, 'category' => 'trade'],
            'barrier' => ['weight' => 1.3, 'category' => 'trade'],
            'conflict' => ['weight' => 1.5, 'category' => 'conflict'],
            'dispute' => ['weight' => 1.3, 'category' => 'conflict'],
            
            // Operational Issues
            'cancel' => ['weight' => 1.3, 'category' => 'operations'],
            'postpone' => ['weight' => 1.2, 'category' => 'operations'],
            'closure' => ['weight' => 1.4, 'category' => 'operations'],
            'close' => ['weight' => 1.2, 'category' => 'operations'],
            'shutdown' => ['weight' => 1.5, 'category' => 'operations'],
            'strike' => ['weight' => 1.4, 'category' => 'operations'],
            'protest' => ['weight' => 1.3, 'category' => 'operations'],
            
            // General Negative
            'bad' => ['weight' => 1.1, 'category' => 'general'],
            'worst' => ['weight' => 1.4, 'category' => 'general'],
            'terrible' => ['weight' => 1.5, 'category' => 'general'],
            'negative' => ['weight' => 1.2, 'category' => 'general'],
            'poor' => ['weight' => 1.2, 'category' => 'general'],
            'weak' => ['weight' => 1.2, 'category' => 'general'],
            'damage' => ['weight' => 1.3, 'category' => 'general'],
            'risk' => ['weight' => 1.2, 'category' => 'general'],
            'concern' => ['weight' => 1.1, 'category' => 'general'],
            'worry' => ['weight' => 1.2, 'category' => 'general'],
        ];

        // Insert positive words
        foreach ($positiveWords as $word => $attributes) {
            PositiveWord::create([
                'word' => $word,
                'weight' => $attributes['weight'],
                'category' => $attributes['category']
            ]);
        }

        // Insert negative words
        foreach ($negativeWords as $word => $attributes) {
            NegativeWord::create([
                'word' => $word,
                'weight' => $attributes['weight'],
                'category' => $attributes['category']
            ]);
        }

        $this->command->info('Sentiment words seeded successfully!');
        $this->command->info('Positive words: ' . count($positiveWords));
        $this->command->info('Negative words: ' . count($negativeWords));
    }
}
