<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔧 UPDATE LOKASI SEKOLAH\n";
echo "========================\n\n";

// GANTI DENGAN KOORDINAT SEKOLAH YANG BENAR!
// Cara dapat koordinat:
// 1. Buka Google Maps
// 2. Klik kanan di lokasi sekolah
// 3. Klik koordinat yang muncul (akan ter-copy)
// 4. Paste di bawah

$newLatitude = -6.270600;   // GANTI INI dengan latitude sekolah yang benar
$newLongitude = 107.413900; // GANTI INI dengan longitude sekolah yang benar
$newRadius = 500;           // Radius dalam meter (500m recommended)

echo "Koordinat LAMA:\n";
$settings = App\Models\SchoolSetting::first();
echo "Latitude : " . $settings->latitude . "\n";
echo "Longitude: " . $settings->longitude . "\n";
echo "Radius   : " . $settings->geofence_radius . " meter\n\n";

echo "Koordinat BARU:\n";
echo "Latitude : $newLatitude\n";
echo "Longitude: $newLongitude\n";
echo "Radius   : $newRadius meter\n\n";

echo "Link Google Maps: https://www.google.com/maps?q=$newLatitude,$newLongitude\n\n";

echo "Apakah Anda yakin ingin update? (y/n): ";
$handle = fopen("php://stdin", "r");
$line = fgets($handle);
fclose($handle);

if (trim($line) !== 'y') {
    echo "❌ Dibatalkan.\n";
    exit(0);
}

$settings->update([
    'latitude' => $newLatitude,
    'longitude' => $newLongitude,
    'geofence_radius' => $newRadius,
]);

echo "\n✅ Lokasi berhasil diupdate!\n";
echo "🔄 Refresh browser dan coba lagi.\n";
