<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $action = $request->get('action');
        $userId = $request->get('user_id');
        $modelType = $request->get('model_type');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        $query = ActivityLog::with('user')->latest();
        
        // Search functionality
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter by action
        if ($action) {
            $query->byAction($action);
        }
        
        // Filter by user
        if ($userId) {
            $query->byUser($userId);
        }
        
        // Filter by model type
        if ($modelType) {
            $query->byModel($modelType);
        }
        
        // Filter by date range
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        
        $logs = $query->paginate(20);
        
        // Get summary statistics
        $stats = [
            'total_today' => ActivityLog::today()->count(),
            'logins_today' => ActivityLog::today()->byAction('login')->count(),
            'updates_today' => ActivityLog::today()->byAction('updated')->count(),
            'active_users_today' => ActivityLog::today()->distinct('user_id')->count('user_id'),
        ];
        
        // Get filter options
        $actions = ActivityLog::distinct('action')
            ->whereNotNull('action')
            ->orderBy('action')
            ->pluck('action');
            
        $users = User::select('id', 'name')
            ->whereIn('id', ActivityLog::distinct('user_id')->whereNotNull('user_id')->pluck('user_id'))
            ->orderBy('name')
            ->get();
            
        $modelTypes = ActivityLog::distinct('model_type')
            ->whereNotNull('model_type')
            ->orderBy('model_type')
            ->pluck('model_type');
        
        return view('admin.activity-logs.index', compact(
            'logs', 'stats', 'actions', 'users', 'modelTypes',
            'search', 'action', 'userId', 'modelType', 'dateFrom', 'dateTo'
        ));
    }
    
    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user');
        return view('admin.activity-logs.show', compact('activityLog'));
    }
    
    public function clearOld(Request $request)
    {
        $days = $request->get('days', 90);
        
        $deleted = ActivityLog::where('created_at', '<', now()->subDays($days))->delete();
        
        return redirect()->route('admin.activity-logs.index')
                        ->with('success', "Cleared {$deleted} activity log entries older than {$days} days.");
    }
}
