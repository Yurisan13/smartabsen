<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = App\Models\SchoolSetting::first();

echo "Current radius: " . $settings->geofence_radius . " meter\n";

$settings->update(['geofence_radius' => 500]);

echo "✅ Radius set to 500 meter (recommended for production)\n";
echo "💡 Ini memberikan toleransi untuk GPS yang tidak 100% akurat\n";
