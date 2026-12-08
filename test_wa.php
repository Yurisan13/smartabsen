<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $service = app(\App\Services\WhatsAppService::class);
    $result = $service->sendMessage('085163531397', 'Ini pesan uji coba langsung dari sistem', [
        "1" => "Uji Coba Manual",
        "2" => "Berhasil jam " . date('H:i:s')
    ]);
    
    if ($result) {
        echo "✅ PESAN BERHASIL DIKIRIM KE TWILIO\n";
    } else {
        echo "❌ GAGAL MENGIRIM PESAN (Cek file storage/logs/laravel.log untuk detailnya)\n";
    }
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
