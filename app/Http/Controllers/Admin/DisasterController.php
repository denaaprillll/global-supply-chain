<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DisasterRecord;
use App\Services\DisasterService;
use Illuminate\Http\Request;

class DisasterController extends Controller
{
    public function __construct(
        protected DisasterService $disasterService
    ) {}

    public function index(Request $request)
    {
        $query = DisasterRecord::with('country')
            ->orderByDesc('occurred_at');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('place', 'like', "%{$search}%")
                  ->orWhereHas('country', fn ($cq) =>
                      $cq->where('name', 'like', "%{$search}%")
                  );
            });
        }

        if ($tsunami = $request->query('tsunami')) {
            $query->where('tsunami', (bool) $tsunami);
        }

        $records = $query->paginate(25)->withQueryString();

        $lastSynced = DisasterRecord::max('occurred_at');

        return view('admin.disasters.index', compact('records', 'lastSynced'));
    }

    public function sync()
    {
        try {
            $count = $this->disasterService->sync();
            return back()->with('success', "Synced {$count} disaster events.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }
}
