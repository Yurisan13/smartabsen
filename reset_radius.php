<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = App\Models\SchoolSetting::first();

echo "Current radius: " . $settings->geofence_radius . " meter\n";

// Kembalikan ke normal
$settings->update(['geofence_radius' => 200]);

echo "✅ Radius reset to 200 meter (normal)\n";
