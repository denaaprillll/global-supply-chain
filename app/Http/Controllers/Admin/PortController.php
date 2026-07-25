<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Port;
use App\Services\PortService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortController extends Controller
{
    public function __construct(protected PortService $portService)
    {
    }

    /**
     * Paginated list with search + status + country filters.
     */
    public function index(Request $request): View
    {
        $search    = $request->input('search');
        $status    = $request->input('status');
        $countryId = $request->input('country_id');

        $ports = Port::with('country')
            ->search($search)
            ->when($status,    fn ($q) => $q->where('status', $status))
            ->when($countryId, fn ($q) => $q->where('country_id', $countryId))
            ->orderBy('port_name')
            ->paginate(25)
            ->withQueryString();

        $countries = Country::active()->orderBy('name')->get(['id', 'name']);

        $stats = [
            'total'     => Port::count(),
            'open'      => Port::where('status', 'Open')->count(),
            'congested' => Port::where('status', 'Congested')->count(),
            'closed'    => Port::where('status', 'Closed')->count(),
        ];

        return view('admin.ports.index', compact('ports', 'countries', 'stats', 'search', 'status', 'countryId'));
    }

    /**
     * Single port detail page.
     */
    public function show(Port $port): View
    {
        $port->load('country');

        return view('admin.ports.show', compact('port'));
    }

    /**
     * Trigger a sync from the sea-ports dataset.
     */
    public function sync(Request $request): RedirectResponse
    {
        try {
            $count = $this->portService->sync();

            \App\Services\ActivityLogService::syncPorts($count);

            return redirect()
                ->route('admin.ports.index')
                ->with('success', "Sync complete — {$count} ports imported/updated.");
        } catch (\Throwable $e) {
            \App\Services\ActivityLogService::syncPortsFailed($e->getMessage());

            return redirect()
                ->route('admin.ports.index')
                ->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }
}
