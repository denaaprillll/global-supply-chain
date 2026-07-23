<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class SampleNewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsData = [
            [
                'title' => 'Global Trade Growth Exceeds Expectations in Q3 2024',
                'description' => 'International trade volumes show strong recovery with significant export growth across major economies.',
                'content' => 'Global trade volumes exceeded expectations in the third quarter of 2024, with export growth showing remarkable improvement across major economies. The positive development indicates a strong recovery in international supply chains.',
                'source' => 'Global Trade Monitor',
                'category' => 'economy',
                'published_at' => now()->subDays(1)
            ],
            [
                'title' => 'Shipping Delays Continue to Affect Major Ports Due to Strike Actions',
                'description' => 'Port workers strike causes significant delays and disruption in global shipping operations.',
                'content' => 'Major ports continue to experience severe delays due to ongoing strike actions by port workers. The disruption affects thousands of containers and causes significant congestion in shipping lanes.',
                'source' => 'Maritime News',
                'category' => 'shipping',
                'published_at' => now()->subDays(2)
            ],
            [
                'title' => 'Hurricane Season Brings Weather Challenges to Supply Chain Routes',
                'description' => 'Severe weather patterns disrupt transportation and logistics across multiple regions.',
                'content' => 'This years hurricane season has brought severe weather patterns that cause major disruption to transportation networks. Storm systems create delays and damage to critical supply chain infrastructure.',
                'source' => 'Weather Impact Report',
                'category' => 'weather',
                'published_at' => now()->subDays(3)
            ],
            [
                'title' => 'Economic Inflation Concerns Rise Despite Strong GDP Growth',
                'description' => 'Mixed economic signals show both positive growth indicators and concerning inflation trends.',
                'content' => 'Economic data reveals a complex picture with strong GDP growth alongside rising inflation concerns. Analysts worry about the impact on consumer spending and business investment.',
                'source' => 'Economic Analysis Today',
                'category' => 'economy',
                'published_at' => now()->subDays(4)
            ],
            [
                'title' => 'Innovation in Supply Chain Technology Boosts Efficiency Across Industries',
                'description' => 'New technological solutions optimize logistics operations and improve delivery times.',
                'content' => 'Supply chain technology innovation continues to boost efficiency across industries. Modern solutions optimize logistics operations, streamline processes, and significantly improve delivery times for businesses.',
                'source' => 'Supply Chain Tech Weekly',
                'category' => 'trade',
                'published_at' => now()->subDays(5)
            ],
            [
                'title' => 'Trade War Concerns Escalate as New Tariffs Announced',
                'description' => 'Rising trade tensions create uncertainty in global markets and supply chains.',
                'content' => 'Trade war concerns escalate as governments announce new tariff measures. The conflict creates uncertainty in global markets and threatens to disrupt established supply chain networks.',
                'source' => 'International Trade Alert',
                'category' => 'trade',
                'published_at' => now()->subDays(6)
            ],
            [
                'title' => 'Port Modernization Projects Improve Capacity and Reduce Congestion',
                'description' => 'Infrastructure investments lead to better port performance and smoother operations.',
                'content' => 'Port modernization projects across major shipping hubs improve capacity and reduce congestion. Infrastructure investments lead to better performance, smoother operations, and enhanced efficiency.',
                'source' => 'Port Development News',
                'category' => 'shipping',
                'published_at' => now()->subDays(7)
            ],
            [
                'title' => 'Currency Fluctuations Impact International Business Operations',
                'description' => 'Exchange rate volatility creates challenges for companies with global supply chains.',
                'content' => 'Currency fluctuations continue to impact international business operations. Exchange rate volatility creates significant challenges for companies managing global supply chains and cross-border transactions.',
                'source' => 'Financial Markets Today',
                'category' => 'economy',
                'published_at' => now()->subDays(8)
            ],
            [
                'title' => 'Disaster Recovery Plans Help Companies Maintain Operations During Crisis',
                'description' => 'Effective emergency planning enables business continuity despite natural disasters.',
                'content' => 'Disaster recovery plans prove effective in helping companies maintain operations during crisis situations. Strong emergency planning enables business continuity and resilience despite natural disasters.',
                'source' => 'Risk Management Weekly',
                'category' => 'disaster',
                'published_at' => now()->subDays(9)
            ],
            [
                'title' => 'Supply Chain Shortages Lead to Production Delays and Higher Costs',
                'description' => 'Material shortages create bottlenecks that increase costs and reduce efficiency.',
                'content' => 'Supply chain shortages continue to lead to production delays and higher costs for manufacturers. Material shortages create serious bottlenecks that increase operational costs and reduce efficiency.',
                'source' => 'Manufacturing Report',
                'category' => 'supply_chain',
                'published_at' => now()->subDays(10)
            ]
        ];

        foreach ($newsData as $news) {
            News::create($news);
        }

        $this->command->info('Sample news data seeded successfully!');
        $this->command->info('Created ' . count($newsData) . ' news articles for sentiment analysis.');
    }
}
