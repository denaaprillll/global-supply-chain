<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Port;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortController extends Controller
{
    /**
     * Display port dashboard with map
     */
    public function index(Request $request): View
    {
        try {
            // Enhanced statistics with detailed breakdown
            $totalPorts = Port::count();
            $majorPorts = Port::where('capacity', '>=', 50000)->count();
            $mediumPorts = Port::whereBetween('capacity', [10000, 49999])->count();
            $smallPorts = Port::where('capacity', '<', 10000)->count();
            $countriesWithPorts = Port::distinct('country_id')->count('country_id');
            
            // Status breakdown
            $statusStats = [
                'open' => Port::where('status', 'Open')->count(),
                'limited' => Port::where('status', 'Limited')->count(), 
                'congested' => Port::where('status', 'Congested')->count(),
                'closed' => Port::where('status', 'Closed')->count(),
            ];

            // Risk level breakdown
            $riskStats = [
                'high' => Port::where('congestion_level', '>=', 70)->count(),
                'medium' => Port::whereBetween('congestion_level', [30, 69])->count(),
                'low' => Port::where('congestion_level', '<', 30)->count(),
            ];

            // Get ports with coordinates - limit to 1000 for performance
            $ports = Port::with(['country:id,name,iso2,flag_url'])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderBy('port_name')
                ->limit(1000)
                ->get();

            // Get unique countries for filter dropdown
            $countries = Port::with('country:id,name')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get()
                ->pluck('country.name')
                ->unique()
                ->filter()
                ->sort()
                ->values();

            $stats = [
                'total' => $totalPorts,
                'major' => $majorPorts,
                'medium' => $mediumPorts, 
                'small' => $smallPorts,
                'countries' => $countriesWithPorts,
                'status' => $statusStats,
                'risk' => $riskStats,
            ];

            // Debug info - remove in production
            if ($request->has('debug')) {
                dd([
                    'total_ports' => $totalPorts,
                    'ports_with_coords' => $ports->count(),
                    'countries_count' => $countries->count(),
                    'sample_port' => $ports->first(),
                    'stats' => $stats
                ]);
            }

            return view('user.ports.index', compact(
                'ports', 'countries', 'stats'
            ));
        } catch (\Exception $e) {
            // Debug: Show error if there's an issue
            if ($request->has('debug')) {
                dd('Error in PortController@index: ' . $e->getMessage());
            }
            
            // Return with empty data to prevent crashes
            $ports = collect([]);
            $countries = collect([]);
            $stats = [
                'total' => 0, 'major' => 0, 'medium' => 0, 'small' => 0,
                'countries' => 0, 'status' => [], 'risk' => []
            ];
            
            return view('user.ports.index', compact('ports', 'countries', 'stats'));
        }
    }

    /**
     * Show single port detail page
     */
    public function show(int $id): View
    {
        $port = Port::with(['country', 'statusLogs'])
            ->findOrFail($id);

        // Get nearby ports within ~100km radius
        $nearbyPorts = collect();
        if ($port->latitude && $port->longitude) {
            $nearbyPorts = Port::with('country')
                ->where('id', '!=', $port->id)
                ->whereRaw(
                    '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) < ?',
                    [$port->latitude, $port->longitude, $port->latitude, 100]
                )
                ->limit(10)
                ->get();
        }

        // Mock weather data for demo
        $weather = [
            'temperature' => rand(15, 35) . '°C',
            'condition' => collect(['Sunny', 'Cloudy', 'Rainy', 'Partly Cloudy'])->random(),
            'humidity' => rand(40, 90) . '%',
            'wind_speed' => rand(5, 25) . ' km/h',
        ];

        return view('user.ports.show', compact(
            'port', 'nearbyPorts', 'weather'
        ));
    }
}
