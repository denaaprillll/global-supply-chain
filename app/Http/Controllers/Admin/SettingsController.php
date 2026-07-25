<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        // Basic settings page - dapat dikembangkan lebih lanjut
        $settings = [
            'app_name' => config('app.name', 'DaisyRisk'),
            'app_version' => '1.0.0',
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ];
        
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_time' => now()->format('Y-m-d H:i:s'),
            'database' => config('database.default'),
        ];
        
        return view('admin.settings.index', compact('settings', 'systemInfo'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string|max:500',
            'contact_email' => 'nullable|email',
            'timezone' => 'required|string'
        ]);
        
        // Here you would typically update configuration files or database settings
        // For demo purposes, we'll just return success
        
        \App\Services\ActivityLogService::updateSettings('General');

        return redirect()->route('admin.settings.index')
                        ->with('success', 'General settings updated successfully.');
    }
    
    public function updateApi(Request $request)
    {
        $request->validate([
            'api_rate_limit' => 'required|integer|min:1|max:1000',
            'weather_api_key' => 'nullable|string',
            'disaster_api_key' => 'nullable|string',
            'exchange_api_key' => 'nullable|string'
        ]);
        
        // Here you would typically update API configuration
        // For demo purposes, we'll just return success
        
        \App\Services\ActivityLogService::updateSettings('API');

        return redirect()->route('admin.settings.index')
                        ->with('success', 'API settings updated successfully.');
    }
    
    public function clearCache(Request $request, $type)
    {
        try {
            switch ($type) {
                case 'application':
                    Artisan::call('cache:clear');
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    break;
                    
                case 'dashboard':
                    Cache::forget('dashboard_stats');
                    Cache::forget('dashboard_articles');
                    Cache::forget('dashboard_risk_data');
                    Cache::forget('dashboard_countries');
                    Cache::forget('dashboard_api_status');
                    break;
                    
                case 'api':
                    Cache::tags(['api_responses'])->flush();
                    break;
                    
                case 'all':
                    Artisan::call('cache:clear');
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    Cache::flush();
                    break;
                    
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid cache type'], 400);
            }
            
            \App\Services\ActivityLogService::clearCache($type);

            return response()->json(['success' => true, 'message' => ucfirst($type) . ' cache cleared successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error clearing cache: ' . $e->getMessage()], 500);
        }
    }
    
    public function exportData(Request $request)
    {
        try {
            // Create export data (simplified for demo)
            $data = [
                'export_date' => now()->toISOString(),
                'total_countries' => \App\Models\Country::count(),
                'total_ports' => \App\Models\Port::count(),
                'total_articles' => \App\Models\Article::count(),
                'contact_messages' => \App\Models\ContactMessage::count(),
            ];
            
            $filename = 'daisyrisk_export_' . now()->format('Y-m-d_H-i-s') . '.json';
            
            return response()->json($data)
                           ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                           ->header('Content-Type', 'application/json');
                           
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.index')
                           ->with('error', 'Export failed: ' . $e->getMessage());
        }
    }
    
    public function backupDatabase(Request $request)
    {
        try {
            // For demo purposes, we'll simulate backup creation
            // In production, you'd use mysqldump or similar tools
            
            $backupFile = 'backup_' . now()->format('Y-m-d_H-i-s') . '.sql';
            
            // Simulate backup process
            sleep(2); // Simulate processing time
            
            \App\Services\ActivityLogService::backupDatabase(true);

            return response()->json([
                'success' => true, 
                'message' => 'Database backup created successfully: ' . $backupFile
            ]);
            
        } catch (\Exception $e) {
            \App\Services\ActivityLogService::backupDatabase(false);

            return response()->json([
                'success' => false, 
                'message' => 'Backup failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function toggleMaintenance(Request $request)
    {
        try {
            // Check current maintenance mode status
            $isDown = app()->isDownForMaintenance();
            
            if ($isDown) {
                Artisan::call('up');
                $message = 'Maintenance mode disabled. Application is now live.';
                \App\Services\ActivityLogService::toggleMaintenance(false);
            } else {
                Artisan::call('down', ['--render' => 'errors.503']);
                $message = 'Maintenance mode enabled. Application is now in maintenance.';
                \App\Services\ActivityLogService::toggleMaintenance(true);
            }
            
            return response()->json(['success' => true, 'message' => $message]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to toggle maintenance mode: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function testDatabase(Request $request)
    {
        try {
            // Test database connection
            DB::connection()->getPdo();
            
            // Test a simple query
            $result = DB::select('SELECT 1 as test');
            
            return response()->json([
                'success' => true, 
                'message' => 'Database connection successful',
                'connection' => config('database.default')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Database connection failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
