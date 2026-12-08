<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = App\Models\SchoolSetting::first();

if (!$settings) {
    echo "❌ Tidak ada settings di database!\n";
    exit(1);
}

echo "📍 KONFIGURASI GEOFENCE SAAT INI:\n";
echo "================================\n";
echo "Latitude Sekolah : " . $settings->latitude . "\n";
echo "Longitude Sekolah: " . $settings->longitude . "\n";
echo "Radius Geofence  : " . $settings->geofence_radius . " meter\n\n";

echo "🔗 Link Google Maps:\n";
echo "https://www.google.com/maps?q=" . $settings->latitude . "," . $settings->longitude . "\n\n";

// Test dengan beberapa koordinat
echo "🧪 TEST JARAK DARI BEBERAPA LOKASI:\n";
echo "===================================\n";

$testLocations = [
    ['name' => 'Lokasi Sekolah (exact)', 'lat' => $settings->latitude, 'long' => $settings->longitude],
    ['name' => 'Lokasi +50m utara', 'lat' => $settings->latitude + 0.00045, 'long' => $settings->longitude],
    ['name' => 'Lokasi +100m timur', 'lat' => $settings->latitude, 'long' => $settings->longitude + 0.0009],
    ['name' => 'Lokasi +200m selatan', 'lat' => $settings->latitude - 0.0018, 'long' => $settings->longitude],
];

foreach ($testLocations as $loc) {
    $distance = $settings->calculateDistance(
        $settings->latitude, 
        $settings->longitude, 
        $loc['lat'], 
        $loc['long']
    );
    
    $status = $distance <= $settings->geofence_radius ? '✅ DALAM RADIUS' : '❌ DI LUAR RADIUS';
    
    echo sprintf(
        "%s\n  Jarak: %.2f meter %s\n  Koordinat: %.6f, %.6f\n\n",
        $loc['name'],
        $distance,
        $status,
        $loc['lat'],
        $loc['long']
    );
}

echo "💡 TIPS DEBUGGING:\n";
echo "==================\n";
echo "1. Buka browser DevTools → Console\n";
echo "2. Paste kode ini untuk cek GPS browser:\n";
echo "   navigator.geolocation.getCurrentPosition(pos => console.log('Lat:', pos.coords.latitude, 'Long:', pos.coords.longitude));\n\n";
echo "3. Bandingkan dengan koordinat sekolah di atas\n";
echo "4. Hitung jarak manual: https://www.movable-type.co.uk/scripts/latlong.html\n";
