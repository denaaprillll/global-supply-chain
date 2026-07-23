<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "=================================================\n";
echo "TESTING COUNTRIES SYNC\n";
echo "=================================================\n\n";

try {
    echo "Running: php artisan countries:sync --enrich\n\n";
    
    $exitCode = \Illuminate\Support\Facades\Artisan::call('countries:sync', [
        '--enrich' => true
    ]);
    
    echo \Illuminate\Support\Facades\Artisan::output();
    
    if ($exitCode === 0) {
        echo "\n✅ Sync completed successfully!\n\n";
        
        // Check results
        $totalCountries = \App\Models\Country::count();
        $withFlag = \App\Models\Country::whereNotNull('flag_url')->count();
        $withCoat = \App\Models\Country::whereNotNull('coat_of_arms')->count();
        $withMap = \App\Models\Country::whereNotNull('map_url')->count();
        
        echo "=================================================\n";
        echo "RESULTS\n";
        echo "=================================================\n\n";
        echo "Total Countries: {$totalCountries}\n";
        echo "With Flag URL: {$withFlag} (" . round(($withFlag / $totalCountries) * 100, 1) . "%)\n";
        echo "With Coat of Arms: {$withCoat} (" . round(($withCoat / $totalCountries) * 100, 1) . "%)\n";
        echo "With Map URL: {$withMap} (" . round(($withMap / $totalCountries) * 100, 1) . "%)\n\n";
        
        echo "=================================================\n";
        echo "SAMPLE: 5 COUNTRIES\n";
        echo "=================================================\n\n";
        
        $samples = \App\Models\Country::whereNotNull('flag_url')
            ->limit(5)
            ->get(['iso2', 'name', 'flag_url', 'coat_of_arms', 'map_url']);
            
        foreach ($samples as $country) {
            echo "{$country->iso2} - {$country->name}\n";
            echo "  Flag: {$country->flag_url}\n";
            echo "  Coat: " . ($country->coat_of_arms ?: 'NULL') . "\n";
            echo "  Map: " . ($country->map_url ?: 'NULL') . "\n\n";
        }
        
    } else {
        echo "\n❌ Sync failed with exit code: {$exitCode}\n";
    }
    
} catch (\Throwable $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
