<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    public function __construct(
        protected ExchangeRateService $exchangeRateService
    ) {}

    public function index(Request $request)
    {
        $query = ExchangeRate::with(['baseCurrency', 'targetCurrency'])
            ->orderByDesc('recorded_at');

        if ($search = $request->query('search')) {
            $query->whereHas('targetCurrency', fn ($q) =>
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
            );
        }

        // Show only latest rate per currency pair.
        $rates = $query->paginate(50)->withQueryString();

        $lastUpdated = ExchangeRate::max('recorded_at');

        return view('admin.exchange_rates.index', compact('rates', 'lastUpdated'));
    }

    public function sync()
    {
        try {
            $count = $this->exchangeRateService->sync();
            return back()->with('success', "Synced {$count} exchange rates successfully.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }
}
