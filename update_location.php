<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔧 UPDATE LOKASI SEKOLAH\n";
echo "========================\n\n";

// Ganti dengan koordinat yang benar dari Google Maps
$newLatitude = -6.40267821;  // GANTI INI
$newLongitude = 107.45777926; // GANTI INI
$newRadius = 200; // GANTI INI jika perlu (dalam meter)

echo "Koordinat baru:\n";
echo "Latitude : $newLatitude\n";
echo "Longitude: $newLongitude\n";
echo "Radius   : $newRadius meter\n\n";

echo "Apakah Anda yakin ingin update? (y/n): ";
$handle = fopen("php://stdin", "r");
$line = fgets($handle);
fclose($handle);

if (trim($line) !== 'y') {
    echo "❌ Dibatalkan.\n";
    exit(0);
}

$settings = App\Models\SchoolSetting::first();

if (!$settings) {
    echo "❌ Settings tidak ditemukan!\n";
    exit(1);
}

$settings->update([
    'latitude' => $newLatitude,
    'longitude' => $newLongitude,
    'geofence_radius' => $newRadius,
]);

echo "\n✅ Lokasi berhasil diupdate!\n";
echo "Link Google Maps: https://www.google.com/maps?q=$newLatitude,$newLongitude\n";
