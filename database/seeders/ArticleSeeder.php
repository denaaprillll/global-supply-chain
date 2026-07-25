<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        // Get existing users or create a test user
        $users = User::all();
        if ($users->isEmpty()) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@daisyrisk.com',
                'password' => bcrypt('password'),
                'role' => 'admin'
            ]);
            $users = collect([$user]);
        }

        $user = $users->first();

        $articles = [
            [
                'user_id' => $user->id,
                'title' => 'Global Supply Chain Disruptions: Q4 2026 Analysis',
                'slug' => 'global-supply-chain-disruptions-q4-2026-analysis',
                'content' => 'The fourth quarter of 2026 has witnessed unprecedented disruptions in global supply chains, primarily attributed to severe weather events and geopolitical tensions. Manufacturing hubs in Southeast Asia experienced significant slowdowns due to typhoon activity, while European ports faced delays from labor strikes. Our risk assessment indicates a 23% increase in delivery times across major shipping routes, with electronics and automotive sectors being most affected.',
                'status' => 'published',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Port Congestion Alert: Southeast Asian Maritime Hubs',
                'slug' => 'port-congestion-alert-southeast-asian-maritime-hubs',
                'content' => 'Critical congestion levels detected at major ports in Singapore, Hong Kong, and Shanghai. Current analysis shows average waiting times have increased by 40% compared to last month. Contributing factors include increased holiday season demand, limited berth availability, and ongoing COVID-related operational restrictions. Shipping companies are advised to consider alternative routes through Busan and Yokohama ports.',
                'status' => 'published',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Currency Volatility Impact on Trade Routes',
                'slug' => 'currency-volatility-impact-on-trade-routes',
                'content' => 'Recent fluctuations in major currencies are significantly impacting international trade costs. The USD strength against emerging market currencies has increased procurement costs by an average of 15% for companies sourcing from ASEAN countries. European businesses report similar challenges with GBP volatility post-Brexit adjustments. Risk managers should consider hedging strategies for contracts extending beyond Q1 2027.',
                'status' => 'published',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subHours(18),
                'updated_at' => Carbon::now()->subHours(18),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Climate Risk Assessment: Pacific Shipping Lanes',
                'slug' => 'climate-risk-assessment-pacific-shipping-lanes',
                'content' => 'Enhanced monitoring systems detect elevated storm activity in Pacific shipping corridors. La Niña patterns are expected to intensify through early 2027, potentially affecting trans-Pacific cargo routes. Vessels transiting between North America and Asia should prepare for extended journey times and consider northern route alternatives. Insurance premiums for Pacific crossings have increased by 8% reflecting heightened weather risks.',
                'status' => 'published',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subHours(12),
                'updated_at' => Carbon::now()->subHours(12),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Technology Sector Supply Chain Resilience Report',
                'slug' => 'technology-sector-supply-chain-resilience-report',
                'content' => 'Comprehensive analysis of technology sector supply chain adaptations reveals improved resilience metrics across major manufacturers. Companies implementing AI-driven predictive analytics show 35% better performance in disruption management. Semiconductor supply chains demonstrate particular strength, with new facilities in Taiwan and South Korea providing additional redundancy. However, critical minerals sourcing remains a vulnerability point requiring strategic attention.',
                'status' => 'published',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subHours(8),
                'updated_at' => Carbon::now()->subHours(8),
            ],
            [
                'user_id' => $user->id,
                'title' => 'BREAKING: Major Container Vessel Incident in Suez Canal',
                'slug' => 'breaking-major-container-vessel-incident-in-suez-canal',
                'content' => 'A large container vessel has experienced mechanical failure in the Suez Canal, temporarily blocking northbound traffic. Initial reports suggest the incident occurred near the Great Bitter Lake section. Canal authorities are working to clear the blockage, but delays of 6-12 hours are expected. Alternative routing through the Cape of Good Hope may be necessary for time-sensitive cargo. This is a developing situation with updates provided every 2 hours.',
                'status' => 'published',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subHours(3),
                'updated_at' => Carbon::now()->subHours(1),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Energy Sector Logistics: Winter Preparation Guidelines',
                'slug' => 'energy-sector-logistics-winter-preparation-guidelines',
                'content' => 'As winter approaches in the Northern Hemisphere, energy companies are implementing enhanced logistics protocols. Natural gas distribution networks show 95% readiness levels, while renewable energy infrastructure requires additional weatherization measures. Coal transport systems are operating at capacity to build strategic reserves. Supply chain managers should prioritize cold-weather equipment maintenance and establish emergency supplier relationships for critical winter months.',
                'status' => 'draft',
                'thumbnail' => null,
                'created_at' => Carbon::now()->subHours(6),
                'updated_at' => Carbon::now()->subHours(4),
            ]
        ];

        // Insert articles
        foreach ($articles as $articleData) {
            Article::create($articleData);
        }

        // Add additional random articles for testing pagination
        for ($i = 1; $i <= 15; $i++) {
            Article::create([
                'user_id' => $user->id,
                'title' => "Supply Chain Update #$i: Regional Analysis and Trends",
                'slug' => "supply-chain-update-$i-regional-analysis-and-trends",
                'content' => "Detailed analysis of supply chain conditions in various global regions. This report covers operational metrics, risk assessments, and strategic recommendations for supply chain managers. Data compiled from multiple sources including port authorities, shipping companies, and logistics providers.",
                'status' => rand(0, 100) < 80 ? 'published' : 'draft', // 80% published
                'thumbnail' => null,
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
                'updated_at' => Carbon::now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
