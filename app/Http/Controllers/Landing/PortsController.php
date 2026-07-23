<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Port;
use App\Models\Country;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PortsController extends Controller
{
    /**
     * Display the Ports page with search and filter
     */
    public function index(Request $request): View
    {
        $query = Port::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('port_name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Filter by country
        if ($request->filled('country')) {
            $countryId = $request->input('country');
            $query->where('country_id', $countryId);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Get ports with related data
        $ports = $query->with(['country'])
                      ->paginate(15);

        // Get unique countries for filter dropdown
        $countries = Country::whereHas('ports')
                           ->orderBy('name')
                           ->get();

        return view('landing.ports', [
            'ports' => $ports,
            'countries' => $countries,
            'search' => $request->input('search', ''),
            'selectedCountry' => $request->input('country', ''),
            'selectedStatus' => $request->input('status', ''),
        ]);
    }
}
