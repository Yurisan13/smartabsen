<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔧 UPDATE LOKASI SEKOLAH KE KOORDINAT YANG BENAR\n";
echo "=================================================\n\n";

$newLatitude = -6.402668880619295;
$newLongitude = 107.45777658219083;
$newRadius = 500; // 500 meter (recommended)

$settings = App\Models\SchoolSetting::first();

echo "Koordinat LAMA:\n";
echo "Latitude : " . $settings->latitude . "\n";
echo "Longitude: " . $settings->longitude . "\n";
echo "Radius   : " . $settings->geofence_radius . " meter\n";
echo "Link     : https://www.google.com/maps?q=" . $settings->latitude . "," . $settings->longitude . "\n\n";

echo "Koordinat BARU:\n";
echo "Latitude : $newLatitude\n";
echo "Longitude: $newLongitude\n";
echo "Radius   : $newRadius meter\n";
echo "Link     : https://www.google.com/maps?q=$newLatitude,$newLongitude\n\n";

$settings->update([
    'latitude' => $newLatitude,
    'longitude' => $newLongitude,
    'geofence_radius' => $newRadius,
]);

echo "✅ Lokasi berhasil diupdate!\n";
echo "📍 Koordinat sekolah: $newLatitude, $newLongitude\n";
echo "📏 Radius geofence: $newRadius meter\n\n";

// Test dengan GPS user sebelumnya
$userLat = -6.270600;
$userLong = 107.413900;

$distance = $settings->calculateDistance($newLatitude, $newLongitude, $userLat, $userLong);
$isInside = $distance <= $newRadius;

echo "🧪 TEST DENGAN GPS ANDA SEBELUMNYA:\n";
echo "GPS Anda: $userLat, $userLong\n";
echo "Jarak ke sekolah: " . round($distance, 2) . " meter\n";
echo "Status: " . ($isInside ? "✅ DALAM RADIUS" : "❌ DI LUAR RADIUS (Anda " . round($distance - $newRadius, 0) . "m terlalu jauh)") . "\n\n";

echo "💡 CATATAN:\n";
echo "- Koordinat sekolah sudah diupdate ke lokasi yang benar\n";
echo "- Radius set ke 500m (toleransi GPS tidak akurat)\n";
echo "- Refresh browser dengan Ctrl+Shift+R\n";
echo "- Test absensi lagi dari lokasi sekolah\n";
