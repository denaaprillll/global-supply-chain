<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Port;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortApiController extends Controller
{
    /**
     * GeoJSON-style endpoint consumed by the Leaflet map.
     *
     * Query params:
     *   q        – search port name / code / city
     *   country  – filter by country name (partial, case-insensitive)
     *   status   – filter by status (Open|Limited|Congested|Closed)
     *   limit    – max markers to return (default 5000, hard-cap 10000)
     */
    public function map(Request $request): JsonResponse
    {
        $q       = $request->input('q');
        $country = $request->input('country');
        $status  = $request->input('status');
        $limit   = min((int) ($request->input('limit', 5000)), 10000);

        $ports = Port::query()
            ->with('country:id,name,iso2')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('port_name', 'like', "%{$q}%")
                    ->orWhere('port_code', 'like', "%{$q}%")
                    ->orWhere('city',      'like', "%{$q}%");
            }))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($country, fn ($query) => $query->whereHas('country', function ($sub) use ($country) {
                $sub->where('name', 'like', "%{$country}%");
            }))
            ->select('id', 'port_name', 'port_code', 'city', 'latitude', 'longitude', 'status', 'country_id', 'description')
            ->limit($limit)
            ->get();

        $features = $ports->map(fn ($p) => [
            'type' => 'Feature',
            'geometry' => [
                'type'        => 'Point',
                'coordinates' => [$p->longitude, $p->latitude],
            ],
            'properties' => [
                'id'      => $p->id,
                'name'    => $p->port_name,
                'code'    => $p->port_code,
                'city'    => $p->city ?: null,
                'country' => $p->country?->name ?? 'Unknown',
                'iso2'    => $p->country?->iso2  ?? null,
                'status'  => $p->status,
                'desc'    => $p->description ?: null,
            ],
        ]);

        return response()->json([
            'type'     => 'FeatureCollection',
            'count'    => $features->count(),
            'features' => $features,
        ]);
    }

    /**
     * Quick stats for the stat cards on the port dashboard.
     */
    public function stats(): JsonResponse
    {
        $total     = Port::count();
        $withCoord = Port::whereNotNull('latitude')->whereNotNull('longitude')->count();

        $byStatus = Port::selectRaw('status, COUNT(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        return response()->json([
            'total'      => $total,
            'with_coords'=> $withCoord,
            'open'       => (int) ($byStatus['Open']      ?? 0),
            'limited'    => (int) ($byStatus['Limited']   ?? 0),
            'congested'  => (int) ($byStatus['Congested'] ?? 0),
            'closed'     => (int) ($byStatus['Closed']    ?? 0),
        ]);
    }

    /**
     * Paginated port list for the sidebar / table panel.
     *
     * Query params: q, country, status, page (default 1), per_page (default 50)
     */
    public function list(Request $request): JsonResponse
    {
        $q       = $request->input('q');
        $country = $request->input('country');
        $status  = $request->input('status');
        $perPage = min((int) ($request->input('per_page', 50)), 200);

        $ports = Port::query()
            ->with('country:id,name,iso2,flag_url')
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('port_name', 'like', "%{$q}%")
                    ->orWhere('port_code', 'like', "%{$q}%")
                    ->orWhere('city',      'like', "%{$q}%");
            }))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($country, fn ($query) => $query->whereHas('country', function ($sub) use ($country) {
                $sub->where('name', 'like', "%{$country}%");
            }))
            ->select('id', 'port_name', 'port_code', 'city', 'latitude', 'longitude', 'status', 'country_id', 'congestion_level', 'capacity')
            ->orderBy('port_name')
            ->paginate($perPage);

        return response()->json([
            'data' => $ports->map(fn ($p) => [
                'id'               => $p->id,
                'name'             => $p->port_name,
                'code'             => $p->port_code,
                'city'             => $p->city ?: null,
                'country'          => $p->country?->name ?? 'Unknown',
                'iso2'             => $p->country?->iso2  ?? null,
                'flag'             => $p->country?->flag_url ?? null,
                'status'           => $p->status,
                'congestion_level' => $p->congestion_level,
                'lat'              => $p->latitude,
                'lng'              => $p->longitude,
            ]),
            'meta' => [
                'current_page' => $ports->currentPage(),
                'last_page'    => $ports->lastPage(),
                'total'        => $ports->total(),
                'per_page'     => $ports->perPage(),
            ],
        ]);
    }
}
