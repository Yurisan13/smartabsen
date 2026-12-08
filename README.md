# SmartAbsen — Sistem Absensi Sekolah

Sistem absensi sekolah berbasis web dengan fitur Face Detection, Geofencing, dan notifikasi WhatsApp.

## 🚀 Fitur Utama

- **Face Detection** — Verifikasi wajah menggunakan face-api.js (client-side, offline capable)
- **Geofencing** — Validasi lokasi GPS dengan radius 100 meter dari sekolah
- **Absensi Siswa** — Alur scan NISN → GPS → Wajah → Konfirmasi
- **Absensi Guru** — Alur scan NIP → GPS → Wajah → Konfirmasi
- **Dashboard Admin** — Monitoring kehadiran real-time
- **Dashboard Siswa** — Statistik kehadiran siswa post-scan
- **Dashboard Guru** — Statistik kehadiran guru post-scan
- **Permohonan Izin** — Pengajuan izin/sakit dengan approval workflow
- **Laporan** — Export Excel & PDF dengan berbagai filter
- **Notifikasi WhatsApp** — Kirim notifikasi ke orang tua/guru via Twilio

## 📋 Persyaratan Sistem

- PHP >= 8.1
- Composer
- Node.js >= 18
- MySQL >= 5.7
- Extension PHP: GD, PDO, Mbstring, XML, Ctype, JSON, BCMath

## 🔧 Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/your-repo/smartabsen.git
cd smartabsen
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`:
```env
APP_NAME=SmartAbsen
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartabsen
DB_USERNAME=root
DB_PASSWORD=

# Koordinat sekolah default (Monas Jakarta)
SCHOOL_LAT=-6.175392
SCHOOL_LONG=106.827153
SCHOOL_GEOFENCE_RADIUS=100

# Twilio WhatsApp (opsional)
TWILIO_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_WHATSAPP_FROM=whatsapp:+14155238886
```

### 4. Setup Database
```bash
php artisan migrate
php artisan db:seed
```

### 5. Download Face-API.js Models

Model face-api.js **tidak disertakan** dalam repository karena ukurannya besar. Download manual:

```bash
# Buat folder models
mkdir -p public/models

# Download dari GitHub
# Kunjungi: https://github.com/justadudewhohacks/face-api.js/tree/master/weights

# File yang diperlukan:
# - ssd_mobilenetv1_model-weights_manifest.json
# - ssd_mobilenetv1_model-shard1
# - face_landmark_68_model-weights_manifest.json
# - face_landmark_68_model-shard1
# - face_recognition_model-weights_manifest.json
# - face_recognition_model-shard1
# - face_recognition_model-shard2
```

Atau gunakan script download (memerlukan wget):
```bash
# Windows (PowerShell)
Invoke-WebRequest -Uri "https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights/ssd_mobilenetv1_model-weights_manifest.json" -OutFile "public/models/ssd_mobilenetv1_model-weights_manifest.json"
# Ulangi untuk file lainnya...
```

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

Akses:
- **Admin Dashboard**: http://localhost:8000/admin/dashboard
- **Absensi Siswa**: http://localhost:8000/absensi-siswa
- **Absensi Guru**: http://localhost:8000/absensi-guru
- **Dashboard Siswa**: http://localhost:8000/siswa/login
- **Dashboard Guru**: http://localhost:8000/guru/login

## 👤 Akun Default

Setelah menjalankan seeder, akun tersedia:

### Admin
- **Email**: admin@smartabsen.sch.id
- **Password**: Admin123!

### Operator
- **Email**: operator@smartabsen.sch.id
- **Password**: Operator123!

## 📱 Cara Penggunaan

### Absensi Siswa
1. Akses `/absensi-siswa`
2. Klik "Mulai Absensi"
3. Input NISN (10 digit)
4. Izinkan akses lokasi (GPS)
5. Arahkan wajah ke kamera
6. Sistem verifikasi wajah
7. Absensi tercatat

### Absensi Guru
1. Akses `/absensi-guru`
2. Klik "Mulai Absensi"
3. Input NIP (18 digit) atau kosongkan untuk honorer
4. Izinkan akses lokasi (GPS)
5. Arahkan wajah ke kamera
6. Sistem verifikasi wajah
7. Absensi tercatat

### Dashboard Siswa
1. Akses `/siswa/login`
2. Input NISN
3. Lihat statistik kehadiran, riwayat, dan permohonan izin

### Dashboard Guru
1. Akses `/guru/login`
2. Input NIP
3. Lihat statistik kehadiran, riwayat, dan permohonan izin

### Face Enrollment (Admin)
1. Login sebagai admin
2. Buka halaman Data Siswa/Guru
3. Klik tombol "Daftar Wajah"
4. Arahkan wajah siswa/guru ke kamera
5. Sistem akan mengambil 5 frame terbaik
6. Face descriptor tersimpan di database

## 🔔 Setup Twilio WhatsApp (Opsional)

### Mode Sandbox (Gratis untuk Testing)
1. Daftar di https://www.twilio.com
2. Masuk ke Console → Messaging → Try it Out → Send a WhatsApp message
3. Kirim WA `join <kode-sandbox>` ke +1 415 523 8886 dari nomor yang akan menerima notif
4. Salin Account SID & Auth Token ke `.env`

### Mode Produksi
1. Daftarkan nomor WA bisnis melalui Twilio
2. Ganti `TWILIO_WHATSAPP_FROM` dengan nomor bisnis yang disetujui
3. Tidak perlu join sandbox lagi

## 🛠️ Stack Teknologi

| Layer | Teknologi |
|---|---|
| Framework | Laravel 10 |
| Frontend Reactivity | Livewire 4 + Alpine.js |
| CSS | Tailwind CSS 4 |
| Face Detection | face-api.js (TensorFlow.js based) |
| Database | MySQL |
| Auth Admin | Laravel Breeze (modifikasi) |
| Export Laporan | maatwebsite/excel + barryvdh/laravel-dompdf |
| Notifikasi WA | Twilio WhatsApp API |

## 📁 Struktur Folder

```
smartabsen/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Controller admin
│   │   └── Scan/           # Controller scan absensi
│   ├── Livewire/           # Livewire components
│   ├── Models/             # Eloquent models
│   ├── Exports/            # Excel export classes
│   └── Services/           # Service classes (WhatsApp, etc)
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Data seeders
├── public/
│   └── models/             # face-api.js models
├── resources/
│   ├── views/
│   │   ├── layouts/        # Layout templates
│   │   ├── admin/          # Admin views
│   │   └── scan/           # Scan views (mobile)
│   ├── css/app.css         # Tailwind CSS
│   └── js/
│       ├── app.js          # Main JS + Alpine.js
│       └── face-detector.js # Face detection wrapper
└── routes/web.php          # Application routes
```

## 🔒 Keamanan

- Rate limiting untuk absensi (5 request/menit per IP)
- CSRF protection
- Role-based access control (admin/operator)
- Server-side validation
- Sanitasi upload file
- Face recognition threshold 0.6
- Activity logging via Spatie Activity Log

## 📄 License

MIT License

## 🤝 Kontribusi

Silakan buat Pull Request atau Issue untuk kontribusi.
