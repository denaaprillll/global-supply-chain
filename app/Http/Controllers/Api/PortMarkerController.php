<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Port;
use App\Models\WeatherRecord;
use App\Models\RiskScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PortMarkerController extends Controller
{
    /**
     * Get port detail with weather and risk data for map marker
     */
    public function show(Port $port)
    {
        // Get port with country data
        $port->load(['country']);
        
        // Get latest risk score for the country
        $riskScore = RiskScore::where('country_id', $port->country_id)
            ->latest('calculated_at')
            ->first();
        
        // Get latest weather data for the port location
        $weather = WeatherRecord::where('country_id', $port->country_id)
            ->latest('recorded_at')
            ->first();
        
        // Get latest disaster record
        $latestDisaster = \App\Models\DisasterRecord::where('country_id', $port->country_id)
            ->where('occurred_at', '>=', now()->subDays(30))
            ->latest('occurred_at')
            ->first();
        
        // Fetch real-time weather from Open-Meteo API
        $realtimeWeather = $this->fetchRealtimeWeather($port->latitude, $port->longitude);
        
        // Determine disaster indicators based on weather
        $disasters = $this->getDisasterIndicators($realtimeWeather, $weather, $latestDisaster);
        
        // Calculate risk impact for this port
        $portRiskImpact = $this->calculatePortRiskImpact($riskScore, $disasters);
        
        return response()->json([
            'success' => true,
            'data' => [
                'country' => [
                    'id' => $port->country->id,
                    'name' => $port->country->name,
                    'iso2' => $port->country->iso2,
                    'region' => $port->country->region ?? 'Unknown',
                    'flag_url' => $port->country->flag_url,
                    'latitude' => $port->country->latitude,
                    'longitude' => $port->country->longitude,
                ],
                'port' => [
                    'id' => $port->id,
                    'name' => $port->port_name,
                    'code' => $port->port_code,
                    'city' => $port->city,
                    'coordinates' => [
                        'latitude' => $port->latitude,
                        'longitude' => $port->longitude,
                    ],
                    'capacity' => $port->capacity,
                    'status' => $port->status,
                    'congestion_level' => $port->congestion_level,
                    'congestion_label' => $port->congestion_label,
                ],
                'weather' => [
                    'temperature' => $realtimeWeather['temperature'] ?? null,
                    'condition' => $realtimeWeather['condition'] ?? null,
                    'wind_speed' => $realtimeWeather['wind_speed'] ?? null,
                    'humidity' => $realtimeWeather['humidity'] ?? null,
                    'rainfall' => $realtimeWeather['rainfall'] ?? null,
                    'pressure' => $realtimeWeather['pressure'] ?? null,
                    'last_updated' => $realtimeWeather['last_updated'] ?? null,
                ],
                'disasters' => $disasters,
                'risk_scoring' => [
                    'weather' => round($riskScore->weather_score ?? 0, 1),
                    'economy' => round($riskScore->economy_score ?? 0, 1),
                    'inflation' => round($riskScore->inflation_score ?? 0, 1),
                    'currency' => round($riskScore->currency_score ?? 0, 1),
                    'port' => round($riskScore->port_score ?? 0, 1),
                    'total' => round($riskScore->total_score ?? 0, 1),
                    'level' => $riskScore->risk_level ?? 'Unknown',
                ],
                'impact' => [
                    'risk_impact' => $portRiskImpact,
                    'summary' => $this->generateImpactSummary($riskScore->total_score ?? 0, $disasters),
                ],
            ]
        ]);
    }
    
    /**
     * Fetch real-time weather from Open-Meteo API
     */
    private function fetchRealtimeWeather($latitude, $longitude)
    {
        try {
            $response = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m,pressure_msl',
                'timezone' => 'auto',
            ]);
            
            if ($response->successful()) {
                $current = $response->json()['current'];
                
                return [
                    'temperature' => $current['temperature_2m'] ?? null,
                    'condition' => $this->getWeatherCondition($current['weather_code'] ?? 0),
                    'wind_speed' => $current['wind_speed_10m'] ?? null,
                    'humidity' => $current['relative_humidity_2m'] ?? null,
                    'rainfall' => $current['precipitation'] ?? null,
                    'pressure' => $current['pressure_msl'] ?? null,
                    'last_updated' => now()->toIso8601String(),
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Failed to fetch weather from Open-Meteo: ' . $e->getMessage());
        }
        
        return [
            'temperature' => null,
            'condition' => 'Data unavailable',
            'wind_speed' => null,
            'humidity' => null,
            'rainfall' => null,
            'pressure' => null,
            'last_updated' => null,
        ];
    }
    
    /**
     * Convert WMO weather code to readable condition
     */
    private function getWeatherCondition($code)
    {
        $conditions = [
            0 => 'Clear Sky',
            1 => 'Mainly Clear',
            2 => 'Partly Cloudy',
            3 => 'Overcast',
            45 => 'Foggy',
            48 => 'Foggy (Depositing)',
            51 => 'Light Drizzle',
            53 => 'Moderate Drizzle',
            55 => 'Heavy Drizzle',
            61 => 'Slight Rain',
            63 => 'Moderate Rain',
            65 => 'Heavy Rain',
            71 => 'Slight Snow',
            73 => 'Moderate Snow',
            75 => 'Heavy Snow',
            77 => 'Snow Grains',
            80 => 'Slight Rain Showers',
            81 => 'Moderate Rain Showers',
            82 => 'Violent Rain Showers',
            85 => 'Slight Snow Showers',
            86 => 'Heavy Snow Showers',
            95 => 'Thunderstorm',
            96 => 'Thunderstorm with Hail',
            99 => 'Thunderstorm with Heavy Hail',
        ];
        
        return $conditions[$code] ?? 'Unknown';
    }
    
    /**
     * Determine disaster indicators based on weather data
     */
    private function getDisasterIndicators($realtimeWeather, $dbWeather, $latestDisaster = null)
    {
        $disasters = [];
        
        // Check wind speed (Storm Risk)
        if ($realtimeWeather['wind_speed'] && $realtimeWeather['wind_speed'] > 40) {
            $disasters[] = [
                'type' => 'Strong Wind',
                'severity' => $realtimeWeather['wind_speed'] > 60 ? 'high' : 'medium',
                'description' => 'Wind speed: ' . round($realtimeWeather['wind_speed'], 1) . ' km/h',
                'icon' => '💨',
            ];
        }
        
        // Check rainfall (Heavy Rain)
        if ($realtimeWeather['rainfall'] && $realtimeWeather['rainfall'] > 5) {
            $disasters[] = [
                'type' => 'Heavy Rain',
                'severity' => $realtimeWeather['rainfall'] > 15 ? 'high' : 'medium',
                'description' => 'Rainfall: ' . round($realtimeWeather['rainfall'], 1) . ' mm',
                'icon' => '🌧️',
            ];
        }
        
        // Check weather condition for storms
        $condition = strtolower($realtimeWeather['condition'] ?? '');
        if (strpos($condition, 'thunderstorm') !== false) {
            $disasters[] = [
                'type' => 'Storm Risk',
                'severity' => 'high',
                'description' => 'Thunderstorm detected',
                'icon' => '⛈️',
            ];
        }
        
        // Check temperature extremes (Heatwave)
        if ($realtimeWeather['temperature'] && $realtimeWeather['temperature'] > 40) {
            $disasters[] = [
                'type' => 'Heatwave',
                'severity' => 'medium',
                'description' => 'Temperature: ' . round($realtimeWeather['temperature'], 1) . '°C',
                'icon' => '🌡️',
            ];
        }
        
        // Check database for recent earthquake/tsunami
        if ($latestDisaster) {
            if ($latestDisaster->magnitude >= 5) {
                $disasters[] = [
                    'type' => 'Earthquake',
                    'severity' => $latestDisaster->magnitude >= 6 ? 'high' : 'medium',
                    'description' => 'Magnitude: ' . $latestDisaster->magnitude . 
                                   ($latestDisaster->tsunami ? ' (Tsunami Risk)' : ''),
                    'icon' => '📍',
                ];
            } elseif ($latestDisaster->tsunami) {
                $disasters[] = [
                    'type' => 'Tsunami Warning',
                    'severity' => 'high',
                    'description' => 'Tsunami risk detected at ' . $latestDisaster->place,
                    'icon' => '🌊',
                ];
            }
        }
        
        return !empty($disasters) ? $disasters : [
            [
                'type' => 'No Active Disaster',
                'severity' => 'low',
                'description' => 'Conditions are stable',
                'icon' => '✓',
            ]
        ];
    }
    
    /**
     * Calculate port-specific risk impact
     */
    private function calculatePortRiskImpact($riskScore, $disasters)
    {
        if (!$riskScore) {
            return 0;
        }
        
        $baseScore = $riskScore->total_score ?? 0;
        $disasterMultiplier = count($disasters) > 1 ? 1.5 : 1;
        
        return round($baseScore * $disasterMultiplier);
    }
    
    /**
     * Generate impact summary text
     */
    private function generateImpactSummary($totalScore, $disasters)
    {
        $disasterCount = count($disasters) > 1 ? count($disasters) : 0;
        
        if ($totalScore >= 70) {
            return "High operational risk. " . ($disasterCount > 0 ? 
                "Potential delays caused by " . strtolower($disasters[0]['type'] ?? 'adverse conditions') . 
                " and economic instability." : 
                "Economic instability affecting port operations.");
        } elseif ($totalScore >= 40) {
            return "Moderate disruption is expected. " . ($disasterCount > 0 ? 
                "Port operations remain active but " . strtolower($disasters[0]['type'] ?? 'weather conditions') . 
                " may slow cargo handling." : 
                "Port operations continue with minor delays expected.");
        } else {
            return "Low disruption expected. " . ($disasterCount > 0 ? 
                "Although " . strtolower($disasters[0]['type'] ?? 'weather conditions') . 
                " is present, operations proceed normally." : 
                "No significant operational issues detected.");
        }
    }
}
