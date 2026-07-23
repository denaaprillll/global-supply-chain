<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Country;

echo "=================================================\n";
echo "VERIFIKASI DATA VISUAL NEGARA\n";
echo "=================================================\n\n";

$countries = Country::all();
$totalCountries = $countries->count();

// Statistik
$withFlag = $countries->filter(fn($c) => !empty($c->flag_url))->count();
$withCoat = $countries->filter(fn($c) => !empty($c->coat_of_arms))->count();
$withMap = $countries->filter(fn($c) => !empty($c->map_url))->count();

echo "Total Negara: {$totalCountries}\n";
echo "Dengan Flag URL: {$withFlag} (" . round(($withFlag / $totalCountries) * 100, 1) . "%)\n";
echo "Dengan Coat of Arms: {$withCoat} (" . round(($withCoat / $totalCountries) * 100, 1) . "%)\n";
echo "Dengan Map URL: {$withMap} (" . round(($withMap / $totalCountries) * 100, 1) . "%)\n\n";

echo "=================================================\n";
echo "CONTOH 10 NEGARA PERTAMA\n";
echo "=================================================\n\n";

foreach ($countries->take(10) as $country) {
    echo "{$country->iso2} - {$country->name}\n";
    echo "  Flag URL: " . ($country->flag_url ?: 'NULL') . "\n";
    echo "  Coat of Arms: " . ($country->coat_of_arms ?: 'NULL') . "\n";
    echo "  Map URL: " . ($country->map_url ?: 'NULL') . "\n";
    echo "\n";
}
