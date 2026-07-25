<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $apiName = $request->get('api_name');
        $status = $request->get('status');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        $query = ApiLog::query();
        
        // Search functionality
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('api_name', 'like', "%{$search}%")
                  ->orWhere('endpoint', 'like', "%{$search}%");
            });
        }
        
        // Filter by API name
        if ($apiName) {
            $query->where('api_name', $apiName);
        }
        
        // Filter by status
        if ($status) {
            switch ($status) {
                case 'success':
                    $query->successful();
                    break;
                case 'failed':
                    $query->failed();
                    break;
            }
        }
        
        // Filter by date range
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        
        $logs = $query->latest()->paginate(20);
        
        // Get summary statistics
        $stats = [
            'total_today' => ApiLog::today()->count(),
            'successful_today' => ApiLog::today()->successful()->count(),
            'failed_today' => ApiLog::today()->failed()->count(),
            'avg_response_time' => ApiLog::today()->avg('response_time') ?? 0,
        ];
        
        // Get API names for filter
        $apiNames = ApiLog::distinct('api_name')
            ->whereNotNull('api_name')
            ->orderBy('api_name')
            ->pluck('api_name');
        
        // Get API status overview (last 24 hours)
        $apiStatus = ApiLog::select('api_name')
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw('AVG(response_time) as avg_response_time')
            ->selectRaw('COUNT(CASE WHEN response_code >= 200 AND response_code < 300 THEN 1 END) as successful')
            ->selectRaw('COUNT(CASE WHEN response_code >= 400 THEN 1 END) as failed')
            ->selectRaw('MAX(created_at) as last_request')
            ->where('created_at', '>=', now()->subDay())
            ->groupBy('api_name')
            ->get();
        
        return view('admin.api-logs.index', compact(
            'logs', 'stats', 'apiNames', 'apiStatus', 'search', 'apiName', 'status', 'dateFrom', 'dateTo'
        ));
    }
    
    public function show(ApiLog $apiLog)
    {
        return view('admin.api-logs.show', compact('apiLog'));
    }
    
    public function clearOld(Request $request)
    {
        $days = $request->get('days', 30);
        
        $deleted = ApiLog::where('created_at', '<', now()->subDays($days))->delete();
        
        return redirect()->route('admin.api-logs.index')
                        ->with('success', "Cleared {$deleted} log entries older than {$days} days.");
    }
}
