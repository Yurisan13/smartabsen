<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = App\Models\SchoolSetting::first();
$userLat = -6.402785;
$userLong = 107.457907;
$distance = $settings->calculateDistance((float) $settings->latitude, (float) $settings->longitude, $userLat, $userLong);

echo "School: {$settings->latitude}, {$settings->longitude}\n";
echo "User: {$userLat}, {$userLong}\n";
echo "Radius: {$settings->geofence_radius} m\n";
echo "Distance: " . round($distance, 2) . " m\n";
echo $distance <= $settings->geofence_radius ? "✅ DALAM RADIUS\n" : "❌ DI LUAR RADIUS\n";
