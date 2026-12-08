<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = App\Models\SchoolSetting::first();

echo "Current radius: " . $settings->geofence_radius . " meter\n";

$settings->update(['geofence_radius' => 20000]);

echo "✅ Radius updated to 20,000 meter (20 km) for testing\n";
echo "⚠️  JANGAN LUPA kembalikan ke 200m setelah testing!\n";
