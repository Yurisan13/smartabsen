# LEARNING.md - Dokumentasi Persiapan Sidang Skripsi
# Project: SmartAbsen

Dokumen ini dibuat untuk membantu memahami cara kerja sistem SmartAbsen secara mendalam.

---

## DAFTAR ISI

1. Ringkasan Project
2. Arsitektur & Alur Sistem
3. Tech Stack & Alasan Pemilihannya
4. Fitur Utama & Cara Kerjanya
5. Struktur Database
6. Autentikasi & Otorisasi
7. Keamanan
8. Deployment
9. Kemungkinan Pertanyaan Sidang & Jawaban
10. Istilah Teknis Penting

---
## 1. RINGKASAN PROJECT

### Nama Project
SmartAbsen - Sistem Absensi Cerdas Berbasis Face Recognition dan GPS

### Tujuan Project
SmartAbsen adalah aplikasi web yang mengotomatisasi proses absensi di sekolah.
Menggantikan absensi manual yang rawan manipulasi dengan verifikasi biometrik (wajah)
dan verifikasi lokasi (GPS).

### Masalah yang Diselesaikan

| Masalah Lama                            | Solusi SmartAbsen                                           |
|-----------------------------------------|-------------------------------------------------------------|
| Siswa/guru bisa titip absen ke teman    | Verifikasi wajah real-time, tidak bisa diwakilkan           |
| Absen dari luar sekolah                 | Validasi GPS/Geofence - harus dalam radius sekolah          |
| Orang tua tidak tahu kehadiran anak     | Notifikasi WhatsApp otomatis ke orang tua                   |
| Rekap absensi manual memakan waktu      | Laporan digital, ekspor ke Excel dan PDF kapan saja         |
| Tidak ada sistem izin yang terstruktur  | Pengajuan izin online dengan alur approval wali kelas/admin |

### Siapa yang Menggunakan?
- Admin/Operator : mengelola data sekolah, siswa, guru, laporan (login email+password)
- Guru/Wali Kelas : lihat absensi kelas, kelola siswa, setujui izin (login NIP)
- Siswa           : absensi, lihat riwayat, ajukan izin (cukup NISN, tanpa password)
- Orang Tua       : terima notifikasi WhatsApp otomatis (tidak perlu akses aplikasi)

---
## 2. ARSITEKTUR & ALUR SISTEM

### Pola Arsitektur: MVC (Model-View-Controller)

SmartAbsen menggunakan MVC standar Laravel + Livewire untuk interaktivitas tinggi.

`
Browser/Client
     |
     | HTTP Request
     v
  Routes (web.php)       <- "URL ini dikerjakan siapa?"
     |
     v
  Middleware             <- "Boleh masuk tidak?"
  (Auth, Role, RateLimit)
     |
     v
  Controller             <- "Apa yang harus dilakukan?"
  (StudentAttendanceController, dll)
     |
     |-- Memanggil --> Model (Student, Attendance, dll)
     |                 <-> Database (MySQL)
     |
     |-- Memanggil --> Service (WhatsAppService)
                        <-> API Eksternal (Twilio/WhatsApp)
     |
     v
  View (Blade Template) <- HTML yang dikirim ke browser
     |
     v (atau JSON untuk AJAX)
  Browser/Client
`

### Alur Request Konkret: Siswa Absen Masuk

1. Siswa buka URL /absensi-siswa/input-nisn
2. Routes cocokkan ke StudentAttendanceController@inputNisn, lewati middleware attendance.limit
3. Middleware AttendanceRateLimit cek apakah IP sudah lebih dari 30 request/menit
4. Controller inputNisn dipanggil, ambil settings, render view form NISN
5. Siswa isi NISN, submit -> verifyNisn() dipanggil
6. Cek NISN di database via Model Student
7. Jika valid, redirect ke halaman face detection /face/{nisn}
8. Di halaman face: face-api.js load model AI dari public folder, aktifkan kamera
9. face-api.js deteksi wajah, ekstrak 128 angka float (face descriptor)
10. Browser ambil koordinat GPS via navigator.geolocation
11. AJAX POST /verify-face {nisn, face_descriptor[128], gps_lat, gps_long, type}
12. Server validasi:
    a. GPS Accuracy: apakah sinyal cukup presisi?
    b. Geofence: apakah dalam radius sekolah? (Haversine formula)
    c. Face: apakah Euclidean distance descriptor <= 0.6?
    d. Waktu: apakah dalam jam absensi?
    e. Status: apakah belum absen hari ini?
13. Jika semua lolos -> simpan ke tabel attendances
14. Kirim notifikasi WhatsApp ke orang tua via WhatsAppService -> Twilio API
15. Return JSON {success: true} -> browser redirect ke halaman sukses

### Komponen Livewire

Livewire digunakan untuk halaman admin yang butuh filter real-time tanpa reload halaman.
Memungkinkan kode PHP berinteraksi dengan tampilan tanpa menulis JavaScript manual.

Folder: app/Livewire/ dengan sub-folder:
- Auth/       - Komponen autentikasi
- Dashboard/  - Dashboard interaktif
- Guru/       - Manajemen guru
- Izin/       - Manajemen izin
- Kelas/      - Manajemen kelas
- Laporan/    - Laporan absensi
- Pengaturan/ - Pengaturan sekolah
- Siswa/      - Manajemen siswa

---
## 3. TECH STACK & ALASAN PEMILIHANNYA

### Backend (Server-side)

| Library/Framework          | Versi   | Fungsi                               | Alasan Dipilih                                          |
|----------------------------|---------|--------------------------------------|---------------------------------------------------------|
| PHP                        | ^8.1    | Bahasa pemrograman utama             | Standar web server, Laravel berjalan di PHP             |
| Laravel                    | ^10.10  | Framework utama (routing, ORM, dll)  | PHP framework terpopuler, MVC built-in, ekosistem kaya |
| Livewire                   | ^4.3    | Komponen UI interaktif               | Halaman admin dinamis tanpa JavaScript manual           |
| barryvdh/laravel-dompdf    | ^3.1    | Generate PDF laporan                 | Konversi HTML ke PDF, tidak perlu service eksternal     |
| maatwebsite/excel          | ^3.1    | Import/Export Excel (.xlsx)          | Library terlengkap Laravel untuk Excel                  |
| twilio/sdk                 | ^8.11   | Kirim notifikasi WhatsApp            | Provider WA API terpercaya dengan PHP SDK resmi         |
| intervention/image         | 3       | Proses/resize foto wajah             | Mudah manipulasi gambar tanpa kode GD/ImageMagick       |
| guzzlehttp/guzzle          | ^7.2    | HTTP Client untuk API eksternal      | HTTP client standar PHP                                 |
| spatie/laravel-activitylog | ^4.12   | Logging aktivitas (audit trail)      | Tracking siapa mengubah apa, akuntabilitas sistem       |
| laravel/sanctum            | ^3.3    | Autentikasi API token                | Disiapkan untuk kebutuhan API di masa depan             |
| Carbon                     | bawaan  | Manipulasi tanggal dan waktu         | Kalkulasi keterlambatan, rentang tanggal, dll           |

### Frontend (Client-side)

| Library/Framework | Versi  | Fungsi                              | Alasan Dipilih                                        |
|-------------------|--------|-------------------------------------|-------------------------------------------------------|
| TailwindCSS       | ^3.1   | Framework CSS untuk styling          | Utility-first, desain konsisten dan cepat             |
| Alpine.js         | ^3.4.2 | Interaktivitas ringan di browser     | Toggle dropdown, modal - lebih ringan dari Vue/React  |
| Vite              | ^5.0   | Build tool / module bundler          | Sangat cepat untuk development (HMR)                  |
| face-api.js       | public | Deteksi dan pengenalan wajah         | Berjalan di browser (client-side), privasi terjaga    |
| Axios             | ^1.6.4 | HTTP client JavaScript               | Kirim request AJAX dari browser ke server             |

### Mengapa face-api.js dijalankan di client (browser), bukan di server?

Keputusan arsitektur penting ini sering ditanyakan penguji:

1. PERFORMA: Proses deteksi wajah berat secara komputasi. Client-side mendistribusikan
   beban ke setiap perangkat, server tidak kewalahan melayani banyak pengguna sekaligus.

2. BANDWIDTH: Cukup kirim 128 angka float (face descriptor, sangat kecil), 
   bukan foto berukuran besar (ratusan KB hingga MB).

3. PRIVASI: Foto wajah tidak pernah dikirim ke server, hanya data matematiknya.
   Ini lebih aman dari sisi privasi pengguna.

4. KECEPATAN UX: Proses terjadi langsung di device pengguna, terasa lebih responsif
   karena tidak perlu menunggu upload dan download dari server.

---
## 4. FITUR UTAMA & CARA KERJANYA

### 4.1 ABSENSI FACE RECOGNITION

Deskripsi: Fitur inti - siswa/guru absen dengan memindai wajah menggunakan kamera HP/laptop.

File yang Terlibat:
- routes/web.php                                           - URL /absensi-siswa/* dan /absensi-guru/*
- app/Http/Controllers/StudentAttendanceController.php     - Semua logic absensi siswa (386 baris)
- app/Http/Controllers/TeacherAttendanceController.php     - Semua logic absensi guru (mirip)
- app/Http/Middleware/AttendanceRateLimit.php               - Batasi 30 request/menit per IP
- app/Models/Student.php                                   - Akses data siswa dan face descriptor
- app/Models/Attendance.php                                - Simpan/baca data kehadiran
- app/Models/SchoolSetting.php                             - Ambil radius geofence, jam absensi
- app/Services/WhatsAppService.php                         - Kirim notifikasi ke orang tua

Logic Penting - Cara Face Recognition Bekerja:

Sistem menggunakan FACE DESCRIPTOR: array 128 angka desimal yang merepresentasikan
"sidik jari" matematis wajah seseorang. Dua wajah orang yang sama akan menghasilkan
descriptor yang nilainya "dekat" secara matematis.

Cara mengukur kemiripan: EUCLIDEAN DISTANCE (jarak antar dua titik, tapi dalam 128 dimensi)

  Jarak = sqrt( (a1-b1)^2 + (a2-b2)^2 + ... + (a128-b128)^2 )

  - Jarak <= 0.6 : wajah COCOK (orang yang sama)
  - Jarak >  0.6 : wajah TIDAK COCOK

Proses Pendaftaran Wajah (oleh admin):
  foto siswa diambil via kamera browser
  -> face-api.js ekstrak 128 angka float (face descriptor)
  -> Disimpan ke kolom face_descriptor (JSON) di tabel students

Proses Absensi (oleh siswa):
  Kamera tangkap wajah
  -> face-api.js ekstrak 128 angka baru
  -> Dikirim ke server via POST
  -> Server ambil descriptor tersimpan dari DB
  -> Hitung Euclidean distance
  -> Bandingkan dengan threshold 0.6
  -> Jika cocok, lanjutkan proses absensi

Threshold 0.6 adalah rekomendasi resmi dokumentasi face-api.js untuk keseimbangan
antara keketatan (tidak mudah tertipu foto) dan kemudahan (toleransi variasi cahaya).

---
### 4.2 VALIDASI GPS / GEOFENCE

Deskripsi: Memastikan absensi hanya bisa dilakukan dari dalam lingkungan sekolah.

Cara Kerja:
1. Admin simpan koordinat sekolah (lat, long) dan radius (meter) di pengaturan sekolah
2. Saat absensi, browser minta izin GPS pengguna via navigator.geolocation API
3. Koordinat GPS dikirim bersama face descriptor ke server
4. Server hitung jarak menggunakan RUMUS HAVERSINE

Haversine vs Pythagoras:
  Pythagoras mengasumsikan bidang datar. Bumi melengkung, sehingga untuk menghitung
  jarak menggunakan koordinat lintang-bujur (lat/long) harus pakai Haversine agar
  hasil akurat. Implementasi: SchoolSetting::calculateDistance()

Dua Lapis Validasi GPS:
1. AKURASI GPS: Jika sinyal GPS lemah (akurasi > radius sekolah meter), absensi ditolak
   karena data koordinat tidak bisa dipercaya
2. JARAK DARI SEKOLAH: Jika koordinat pengguna > geofence_radius meter dari koordinat
   sekolah, absensi ditolak

### 4.3 NOTIFIKASI WHATSAPP OTOMATIS

Deskripsi: Setiap absensi masuk/pulang, orang tua/guru langsung mendapat WA otomatis.

Alur Teknis:
  Absensi berhasil disimpan ke DB
  -> Controller panggil WhatsAppService->sendStudentAttendanceNotification()
  -> Service format pesan teks (emoji + nama siswa + kelas + jam + status)
  -> Nomor HP orang tua diformat ke format internasional (+62...)
  -> Pesan dikirim via Twilio PHP SDK -> Twilio API -> WhatsApp

File: app/Services/WhatsAppService.php
Config .env: TWILIO_SID, TWILIO_AUTH_TOKEN, TWILIO_WHATSAPP_FROM

Mengapa Twilio?
WhatsApp tidak punya API publik untuk developer. Harus melalui approved business
partner. Twilio adalah provider terakreditasi dengan PHP SDK resmi yang mudah
diintegrasikan ke Laravel. Mendukung Sandbox untuk testing tanpa akun WA Business.

Isi Pesan Notifikasi:
- Nama siswa, kelas, tanggal
- Jam masuk atau jam pulang
- Status (hadir/terlambat) dan berapa menit terlambat jika ada
- Footer otomatis dari sistem sekolah

### 4.4 MANAJEMEN WALI KELAS (HOMEROOM TEACHER)

Deskripsi: Guru yang menjadi wali kelas punya akses khusus kelola siswa dan izin.

Cara Akses:
Guru login dengan NIP -> sistem cek di DB -> redirect ke /guru/dashboard/{id}
Jika guru tersebut adalah wali kelas (ada di kolom homeroom_teacher_id di tabel classes),
menu tambahan "Kelola Kelas" muncul di dashboard.

Relasi Database:
  teachers.id <-- classes.homeroom_teacher_id
                       |
                       v
                  students.class_id -> classes.id
                       |
                       v
             permission_requests.nisn -> students.nisn

Fitur Wali Kelas:
- Tambah siswa ke kelas manual (form input data siswa)
- Import siswa dari Excel (template bisa didownload)
- Lihat daftar siswa dan riwayat kehadiran setiap siswa
- Setujui atau tolak pengajuan izin siswa di kelasnya

File Utama: app/Http/Controllers/TeacherDashboardController.php (600+ baris)

### 4.5 SISTEM IZIN SISWA

Deskripsi: Siswa ajukan izin (izin/sakit) online, disetujui wali kelas atau admin.

Alur Pengajuan:
1. Siswa login dengan NISN -> masuk dashboard /siswa/dashboard/{nisn}
2. Klik "Ajukan Izin" -> isi form (jenis izin, tanggal mulai-selesai, alasan, lampiran surat)
3. Status awal: PENDING (menunggu)
4. Wali kelas/admin buka daftar izin -> approve atau reject dengan alasan
5. Notifikasi WhatsApp dikirim ke orang tua tentang status izin
6. Jika disetujui, record absensi di hari tersebut diperbarui: status jadi "izin" atau "sakit"

Status yang Mungkin:
- pending  : baru diajukan, menunggu keputusan
- approved : disetujui
- rejected : ditolak, ada kolom rejection_reason untuk alasan penolakan

File yang Terlibat:
- app/Models/PermissionRequest.php                           - Model izin siswa
- app/Models/TeacherPermissionRequest.php                    - Model izin guru (terpisah)
- app/Http/Controllers/StudentDashboardController.php        - Siswa ajukan izin
- app/Http/Controllers/TeacherDashboardController.php        - Wali kelas approve/reject
- app/Http/Controllers/Admin/PermissionRequestController.php - Admin kelola semua izin

### 4.6 LAPORAN & EKSPOR DATA

Export ke Excel:
  Controller terima filter (tanggal, kelas, status)
  -> Panggil Excel::download(new StudentAttendanceExport(), )
  -> Class StudentAttendanceExport baca data dari DB, format ke spreadsheet
  -> File .xlsx langsung diunduh browser

Export ke PDF:
  Controller ambil data dari DB
  -> Panggil Pdf::loadView('admin.reports.pdf.student', )->download()
  -> DomPDF konversi Blade template (HTML+CSS) menjadi file PDF
  -> File PDF langsung diunduh browser

File yang Terlibat:
- app/Http/Controllers/Admin/ReportController.php - Semua logic laporan
- app/Exports/StudentAttendanceExport.php          - Kelas export Excel siswa
- app/Exports/TeacherAttendanceExport.php          - Kelas export Excel guru

### 4.7 REGISTRASI WAJAH (ADMIN)

Sebelum bisa absen, wajah siswa/guru HARUS didaftarkan admin terlebih dahulu.

Alur:
Admin buka /admin/students/{id}/face-registration
-> Kamera browser aktif
-> face-api.js deteksi wajah dari frame kamera
-> Admin klik "Simpan Wajah"
-> Browser ekstrak 128 float descriptor
-> POST ke /admin/students/{id}/face
-> Server simpan ke kolom face_descriptor di tabel students (tipe JSON)

Jika ingin hapus wajah: DELETE /admin/students/{id}/face -> face_descriptor di-set NULL

File: app/Http/Controllers/Admin/StudentController.php (method storeFace, deleteFace)
      app/Http/Controllers/Admin/TeacherController.php (sama untuk guru)

---
## 5. STRUKTUR DATABASE

### Diagram Relasi (ERD Sederhana)

  users (id)
    |
    +-- digunakan sebagai "approved_by" di permission_requests & teacher_permission_requests

  classes (id, homeroom_teacher_id -> teachers.id)
    |
    +-- students (class_id -> classes.id, NISN sebagai primary key string)
          |
          +-- attendances (nisn -> students.nisn)
          |
          +-- permission_requests (nisn -> students.nisn, approved_by -> users.id)

  teachers (id)
    |
    +-- teacher_attendances (teacher_id -> teachers.id)
    |
    +-- teacher_permission_requests (teacher_id -> teachers.id)

  school_settings (hanya 1 record - singleton pattern)

---

### TABEL: users - Akun Admin/Operator

| Kolom            | Tipe                        | Keterangan                            |
|------------------|-----------------------------|---------------------------------------|
| id               | bigint (auto increment)     | Primary key                           |
| name             | varchar                     | Nama pengguna                         |
| email            | varchar (unique)            | Email untuk login                     |
| password         | varchar                     | Bcrypt hash - BUKAN teks biasa!       |
| role             | enum('admin','operator')    | Peran pengguna di sistem              |
| email_verified_at| timestamp nullable          | Verifikasi email                      |

Catatan: Kolom 'role' ditambahkan lewat migration TERPISAH setelah tabel dibuat.
         Ini adalah praktik "incremental migration" yang baik - tidak ubah migration lama.

---

### TABEL: classes - Data Kelas

| Kolom               | Tipe                        | Keterangan                            |
|---------------------|-----------------------------|---------------------------------------|
| id                  | bigint (auto)               | Primary key                           |
| name                | varchar                     | Nama kelas (contoh: X IPA 1)          |
| grade               | varchar                     | Tingkat (X, XI, XII)                  |
| major               | varchar                     | Jurusan (IPA, IPS, Teknik, dll)       |
| academic_year       | varchar                     | Tahun ajaran (contoh: 2025/2026)      |
| homeroom_teacher_id | bigint nullable             | FK ke teachers.id - ini wali kelas    |
| status              | enum('active','inactive')   | Status kelas                          |

Kenapa homeroom_teacher_id nullable?
Kelas bisa belum punya wali kelas ditetapkan. nullOnDelete() berarti jika guru dihapus,
kolom ini jadi NULL - bukan error/gagal.

---

### TABEL: teachers - Data Guru

| Kolom         | Tipe                               | Keterangan                              |
|---------------|------------------------------------|------------------------------------------|
| id            | bigint (auto)                      | Primary key                              |
| nip           | varchar(18) nullable unique        | NIP guru. NULLABLE karena guru honorer   |
| name          | varchar                            | Nama guru                                |
| email         | varchar unique                     | Email                                    |
| phone         | varchar                            | No HP (untuk notifikasi WA)              |
| subject       | varchar                            | Mata pelajaran yang diampu               |
| position      | varchar                            | Jabatan: Guru, Wali Kelas, dll           |
| employee_type | enum('pns','honorer','kontrak')     | Jenis kepegawaian                        |
| face_photo    | varchar                            | Path foto wajah                          |
| face_descriptor| JSON                              | Array 128 float untuk face recognition   |
| status        | enum('active','inactive')          | Status aktif                             |

---

### TABEL: students - Data Siswa

| Kolom          | Tipe                       | Keterangan                                    |
|----------------|----------------------------|-----------------------------------------------|
| nisn           | varchar(10) PRIMARY KEY    | NISN sebagai primary key - BUKAN auto-increment! |
| name           | varchar                    | Nama siswa                                    |
| class_id       | bigint                     | FK ke classes.id                              |
| major          | varchar                    | Jurusan (disalin dari kelas saat input)        |
| academic_year  | varchar                    | Tahun ajaran                                  |
| face_photo     | varchar                    | Path foto wajah                               |
| face_descriptor| JSON                       | Array 128 float (NULL = belum daftar wajah)   |
| parent_phone   | varchar                    | No HP orang tua (untuk notif WA)              |
| student_phone  | varchar                    | No HP siswa sendiri                           |
| address        | text                       | Alamat                                        |
| birth_date     | date                       | Tanggal lahir                                 |
| gender         | enum('L','P')              | Jenis kelamin                                 |
| status         | enum('active','inactive')  | Status siswa                                  |

MENGAPA NISN SEBAGAI PRIMARY KEY (bukan auto-increment)?
- NISN adalah identitas nasional unik yang diterbitkan pemerintah untuk setiap siswa Indonesia
- Lebih bermakna dari angka otomatis (ID=5 tidak menjelaskan siapa orangnya)
- Menyederhanakan relasi antar tabel - tabel attendances dan permission_requests
  langsung pakai NISN sebagai foreign key tanpa tabel mapping tambahan
- Lebih mudah di-trace ketika debugging (langsung tahu ini data siapa)
- Di model: protected $primaryKey = 'nisn'; public  = false;

---

### TABEL: attendances - Data Kehadiran Siswa

| Kolom          | Tipe                                           | Keterangan                         |
|----------------|------------------------------------------------|------------------------------------|
| id             | bigint (auto)                                  | Primary key                        |
| nisn           | varchar(10)                                    | FK ke students.nisn                |
| date           | date                                           | Tanggal absensi                    |
| check_in       | time nullable                                  | Jam masuk                          |
| check_out      | time nullable                                  | Jam pulang (NULL = belum pulang)   |
| status         | enum('hadir','terlambat','izin','sakit','alpha')| Status kehadiran                   |
| method         | enum('face_scan','manual')                     | Cara absensi                       |
| gps_lat        | decimal(10,8)                                  | Latitude saat absensi              |
| gps_long       | decimal(11,8)                                  | Longitude saat absensi             |
| face_confidence| float                                          | Nilai keyakinan wajah (0-1)        |
| late_minutes   | integer                                        | Jumlah menit keterlambatan         |
| ip_address     | varchar(45)                                    | IP pengguna saat absensi           |

CONSTRAINT PENTING: UNIQUE(nisn, date)
Satu siswa HANYA BOLEH satu record per hari - dijaga di level DATABASE, bukan hanya logika controller.
Ini adalah failsafe terakhir untuk mencegah double absensi.

---

### TABEL: permission_requests - Pengajuan Izin Siswa

| Kolom            | Tipe                              | Keterangan                              |
|------------------|-----------------------------------|-----------------------------------------|
| id               | bigint (auto)                     | Primary key                             |
| nisn             | varchar(10)                       | FK ke students.nisn                     |
| type             | enum('izin','sakit')              | Jenis permohonan                        |
| start_date       | date                              | Tanggal mulai izin                      |
| end_date         | date                              | Tanggal selesai izin                    |
| reason           | text                              | Alasan izin                             |
| attachment       | varchar                           | Path file lampiran (surat dokter, dll)  |
| status           | enum('pending','approved','rejected')| Status permohonan                    |
| approved_by      | bigint nullable                   | FK ke users.id (siapa yang menyetujui)  |
| rejection_reason | text                              | Alasan penolakan (jika ditolak)         |

---

### TABEL: school_settings - Pengaturan Sekolah

| Kolom                     | Tipe           | Keterangan                               |
|---------------------------|----------------|------------------------------------------|
| school_name               | varchar        | Nama sekolah                             |
| latitude                  | decimal(10,8)  | Koordinat lat sekolah (GPS)              |
| longitude                 | decimal(11,8)  | Koordinat long sekolah (GPS)             |
| geofence_radius           | integer        | Radius area sekolah dalam METER          |
| student_check_in_times    | JSON           | Jam masuk siswa per hari {"monday":"07:00"} |
| student_check_out_times   | JSON           | Jam pulang siswa per hari                |
| teacher_check_in_times    | JSON           | Jam masuk guru per hari                  |
| teacher_check_out_times   | JSON           | Jam pulang guru per hari                 |
| student_tolerance_minutes | integer        | Toleransi keterlambatan siswa (menit)    |
| teacher_tolerance_minutes | integer        | Toleransi keterlambatan guru (menit)     |
| attendance_enabled        | boolean        | Aktifkan/nonaktifkan seluruh sistem      |
| logo_path                 | varchar        | Path logo sekolah                        |

POLA SINGLETON: SchoolSetting::getSettings()
Selalu ambil satu record pertama. Jika tidak ada, buat dengan nilai default otomatis.
Tujuan: selalu ada satu sumber konfigurasi yang valid, mencegah error "settings null".

---
## 6. AUTENTIKASI & OTORISASI

### Sistem Login Admin (Laravel Breeze)

Admin dan operator pakai autentikasi standar Laravel yang di-generate Laravel Breeze:
- Login dengan email + password
- Password di-hash dengan bcrypt (otomatis: di User model ada 'password' => 'hashed' di $casts)
- Session-based authentication (BUKAN JWT/token)
- Proteksi CSRF otomatis di setiap form lewat @csrf directive
- Fitur "remember me" tersedia

### Sistem Login Guru & Siswa (Custom, Tanpa Password)

Guru dan siswa TIDAK menggunakan email/password - hanya NIP atau NISN:

  Guru  : input NIP  -> cek di DB -> redirect ke /guru/dashboard/{id}
  Siswa : input NISN -> cek di DB -> redirect ke /siswa/dashboard/{nisn}

Ini disengaja untuk kemudahan di lapangan. Siswa/guru tidak perlu hafal password.
Catatan: URL dashboard berisi ID/NISN yang terekspos, namun data yang tampil hanya
milik orang tersebut. Ini keterbatasan yang perlu diakui jika ditanya penguji.

### Sistem Role (Peran Pengguna Admin)

Role diimplementasikan MANUAL tanpa library pihak ketiga (tidak pakai Spatie Permission):

Dua role yang ada:
  admin    - akses penuh ke semua fitur admin
  operator - akses yang sama dengan admin (dalam implementasi saat ini)

CARA KERJA RoleMiddleware (app/Http/Middleware/RoleMiddleware.php):

  Request masuk
  -> Cek: auth()->check() ? apakah pengguna sudah login?
     TIDAK -> redirect ke halaman login
  -> Cek: apakah user->role ada dalam daftar role yang diizinkan?
     TIDAK -> abort 403 Forbidden ("Anda tidak memiliki akses ke halaman ini")
  -> YA   -> teruskan request ke controller

Cara pakai di Routes (routes/web.php):
  Route::middleware(['auth', 'role:admin,operator'])->prefix('admin')->group(function () {
      // Semua route di sini hanya untuk pengguna ber-role admin ATAU operator
  });

Cara kerja parameter role di middleware: ... adalah variadic parameter,
sehingga satu middleware bisa menerima banyak role sekaligus.

### Middleware Stack Lengkap

| Middleware                | Scope   | Fungsi                                          |
|---------------------------|---------|-------------------------------------------------|
| TrustProxies              | Global  | Percaya pada proxy/load balancer                |
| HandleCors                | Global  | Izinkan cross-origin requests                   |
| VerifyCsrfToken           | Web     | Cegah CSRF attack di setiap form POST/PUT/DELETE|
| EncryptCookies            | Web     | Enkripsi cookie session                         |
| Authenticate (auth)       | Route   | Cek apakah pengguna sudah login                 |
| RoleMiddleware (role)     | Route   | Cek role pengguna sesuai yang diizinkan         |
| AttendanceRateLimit       | Route   | Batasi percobaan absensi (max 30/menit per IP)  |
| RedirectIfAuthenticated   | Route   | Jika sudah login, redirect dari halaman login   |

---
## 7. KEAMANAN

### 1. Validasi Input (Request Validation)
Setiap form yang disubmit divalidasi ketat di controller sebelum menyentuh DB:

Contoh validasi absensi (StudentAttendanceController@verifyFace):
  'nisn'              => 'required|string|size:10'    <- NISN tepat 10 karakter
  'face_descriptor'   => 'required|array|size:128'    <- Harus 128 elemen
  'face_descriptor.*' => 'numeric'                   <- Setiap elemen harus angka
  'type'              => 'required|in:check_in,check_out' <- Hanya dua pilihan valid
  'gps_lat'           => 'required|numeric'           <- Harus angka
  'gps_long'          => 'required|numeric'           <- Harus angka

Jika gagal -> Laravel otomatis return error, database TIDAK tersentuh.

### 2. CSRF Protection (Cross-Site Request Forgery)
Semua form POST/PUT/DELETE dilindungi token CSRF:
- Blade template: @csrf directive menyisipkan hidden input token unik per session
- VerifyCsrfToken middleware memverifikasi token di setiap request modifikasi data
- Mencegah serangan di mana website jahat memanfaatkan cookie login kamu

### 3. Password Hashing
Password admin tidak disimpan teks biasa:
- Laravel otomatis hash dengan bcrypt lewat 'password' => 'hashed' di User model 
- Bcrypt adalah one-way hash - tidak bisa di-decrypt, hanya bisa diverifikasi
- Cost factor bcrypt cukup tinggi untuk menahan brute-force

### 4. Rate Limiting Absensi
AttendanceRateLimit middleware membatasi 30 percobaan per menit per IP:
- Menggunakan Laravel Cache untuk menyimpan hitungan per IP
- Jika melebihi limit -> return HTTP 429 "Too Many Requests"
- Mencegah brute-force di halaman absensi yang bersifat publik (tanpa login)

### 5. Mass Assignment Protection
Setiap model menggunakan $fillable (whitelist kolom yang boleh diisi dari request).
Mencegah penyerang mengirim field tersembunyi seperti is_admin=true atau role=admin.

### 6. Face Descriptor Tersembunyi
Di model Student dan Teacher:
  protected $hidden = ['face_descriptor'];
Data face descriptor tidak terekspos saat model dikonversi ke JSON (API response).
Data sensitif ini hanya diakses saat proses verifikasi, bukan dikirim ke client.

### 7. SQL Injection Prevention
Semua query database menggunakan Eloquent ORM atau Query Builder Laravel yang
secara OTOMATIS menggunakan prepared statements.
Prepared statements memisahkan perintah SQL dan data input - hacker tidak bisa
menyisipkan kode SQL berbahaya lewat input form.

### 8. Validasi GPS Berlapis
Server tidak percaya begitu saja data GPS dari client:
- Akurasi GPS terlalu rendah (lemah) -> DITOLAK
- Jarak lebih dari geofence_radius dari sekolah -> DITOLAK
Pengguna tidak bisa bypass dengan mengirim koordinat palsu yang "dalam radius" 
tanpa kita ketahui karena akurasi GPS juga divalidasi.

---
## 8. DEPLOYMENT

### Development Lokal (Laragon)

SmartAbsen menggunakan Laragon sebagai development server di Windows.
Laragon menyediakan PHP, MySQL, dan Nginx/Apache dalam satu paket siap pakai.

Langkah menjalankan:
  1. Pastikan Laragon aktif (MySQL + Web Server running)
  2. Konfigurasi file .env (database, Twilio, APP_URL, dll)
  3. composer install               <- Install dependencies PHP dari composer.lock
  4. php artisan key:generate       <- Generate APP_KEY untuk enkripsi
  5. php artisan migrate            <- Buat semua tabel database
  6. php artisan db:seed            <- Isi data awal (admin, settings default)
  7. npm install                    <- Install dependencies JavaScript
  8. npm run dev                    <- Jalankan Vite untuk development

### Peran Vite dalam Build Process

Vite adalah build tool yang mengurus aset frontend (CSS dan JavaScript):

DEVELOPMENT (npm run dev):
  - Proses TailwindCSS -> kompilasi class yang dipakai menjadi CSS
  - Proses Alpine.js dan custom JS
  - Hot Module Replacement (HMR): browser auto-refresh saat ada perubahan file,
    tanpa perlu reload manual - sangat mempercepat proses development

PRODUCTION (npm run build):
  - Kompilasi, minifikasi, dan bundle semua aset ke folder public/build/
  - File yang dihasilkan lebih kecil (dikompres, whitespace dihapus)
  - Nama file diberi hash (contoh: app.a1b2c3d4.css) untuk cache busting
  - Blade template otomatis merujuk ke file yang sudah di-build via @vite directive

Konfigurasi di vite.config.js:
  input: [
      'resources/css/app.css',  <- TailwindCSS
      'resources/js/app.js',   <- Alpine.js + custom JavaScript
  ]

### Konfigurasi .env Penting

| Key                    | Keterangan                                           |
|------------------------|------------------------------------------------------|
| APP_KEY                | Kunci enkripsi Laravel (generate: php artisan key:generate) |
| APP_URL                | URL aplikasi (misal: http://smartabsen.test)         |
| DB_DATABASE            | Nama database MySQL                                  |
| DB_USERNAME/PASSWORD   | Kredensial database                                  |
| TWILIO_SID             | Account SID Twilio untuk WhatsApp API                |
| TWILIO_AUTH_TOKEN      | Auth token Twilio                                    |
| TWILIO_WHATSAPP_FROM   | Nomor WhatsApp pengirim Twilio                       |
| TWILIO_ENABLED         | true/false - aktifkan atau nonaktifkan notifikasi WA |

File .env TIDAK di-commit ke Git (ada di .gitignore).
File .env.example berisi template tanpa nilai sensitif sebagai panduan developer baru.

---
## 9. KEMUNGKINAN PERTANYAAN SIDANG & JAWABAN

### Q1: Apa perbedaan sistem absensi konvensional dengan SmartAbsen?

Jawaban:
Sistem konvensional (tanda tangan/panggil nama) rentan titip absen dan pemalsuan,
serta datanya tidak real-time - harus direkap manual. SmartAbsen menggunakan dua
faktor verifikasi: WAJAH (membuktikan identitas - siapa orangnya) dan GPS (membuktikan
lokasi - di mana orangnya). Absensi tidak bisa diwakilkan dan hanya bisa dilakukan
dari dalam sekolah. Orang tua mendapat notifikasi real-time, laporan tersedia digital
kapan saja tanpa rekap manual.

---

### Q2: Bagaimana cara kerja face recognition? Apakah foto siswa dikirim ke server?

Jawaban:
TIDAK. Sistem menggunakan client-side face recognition dengan library face-api.js.
Seluruh proses deteksi dan pengenalan wajah terjadi di browser pengguna.
Yang dikirim ke server hanya face descriptor - array 128 angka float yang
merepresentasikan karakteristik wajah secara matematis (bukan foto asli).
Server menghitung Euclidean distance antara descriptor yang dikirim dan yang tersimpan
di database. Jika jarak ≤ 0.6, wajah dianggap cocok.

Alasan tidak kirim foto ke server:
1. Hemat bandwidth (128 angka vs ratusan KB foto)
2. Lebih cepat (tidak perlu upload-download)
3. Privasi lebih terjaga (foto tidak meninggalkan device)
4. Beban server lebih ringan

---

### Q3: Kenapa memakai Livewire? Apa bedanya dengan hanya Alpine.js?

Jawaban:
Alpine.js hanya bekerja di sisi browser (client-side), cocok untuk interaktivitas
SEDERHANA seperti toggle menu, dropdown, animasi. Logika bisnis tetap harus di PHP.

Livewire memungkinkan komponen PHP berinteraksi langsung dengan tampilan browser
secara real-time TANPA menulis JavaScript manual. Update data di database bisa
dilakukan dan hasilnya langsung terlihat di halaman tanpa full page reload.

Di SmartAbsen, Livewire digunakan di halaman admin yang perlu filter tabel dinamis,
pencarian real-time, update status izin, dll. Kode logika bisnis tetap di PHP (sesuai
prinsip MVC), tapi pengalaman pengguna seperti Single Page Application.

---

### Q4: Kenapa GPS diperlukan jika sudah ada face recognition?

Jawaban:
Face recognition hanya memverifikasi IDENTITAS (siapa orangnya). Tidak memverifikasi
LOKASI (di mana orangnya). Seseorang bisa saja absen dari rumah menggunakan wajahnya
sendiri - face recognition akan tetap berhasil.

GPS menjamin absensi dilakukan dari DALAM sekolah. Kombinasi keduanya adalah:
  Face Recognition + GPS = Two-Factor Attendance
  "Siapa orangnya" + "Di mana lokasinya"

Ini jauh lebih sulit dimanipulasi dibanding hanya salah satunya.

---

### Q5: Bagaimana sistem menentukan siswa "terlambat" atau "hadir"?

Jawaban:
SchoolSetting menyimpan jam_masuk dan toleransi_menit per hari.
Method isAttendanceTimeValid() di SchoolSetting dipanggil setiap absensi.

Logikanya:
  1. Sebelum jam masuk            -> DITOLAK (belum waktunya, coba lagi nanti)
  2. jam_masuk sampai jam_masuk + toleransi_menit -> STATUS = "hadir" (tepat waktu)
  3. Setelah toleransi, sebelum jam pulang -> STATUS = "terlambat", late_minutes dihitung
  4. Setelah jam pulang           -> DITOLAK (absensi masuk sudah ditutup)

Contoh: jam masuk 07:00, toleransi 15 menit
  - Hadir sebelum 07:15    -> hadir
  - Hadir pukul 07:30      -> terlambat 15 menit (07:30 - 07:15 = 15 menit)

---

### Q6: Mengapa NISN digunakan sebagai primary key tabel students?

Jawaban:
NISN (Nomor Induk Siswa Nasional) adalah identitas unik yang diterbitkan pemerintah
untuk setiap siswa Indonesia. Alasan penggunaannya sebagai primary key:

1. BERMAKNA: NISN memang dirancang sebagai identifikasi unik, lebih informatif dari ID=42
2. MENYEDERHANAKAN RELASI: tabel attendances dan permission_requests langsung pakai
   NISN tanpa tabel mapping tambahan
3. MUDAH DI-TRACE: saat debugging, langsung tahu record ini milik siswa ber-NISN xxx
4. KONSISTEN: NISN tidak berubah sepanjang sekolah, aman dijadikan primary key

Di model: protected $primaryKey = 'nisn'; public  = false;
Harus set incrementing=false karena NISN bukan angka auto-generated.

---

### Q7: Apa itu Haversine Formula dan mengapa dipakai untuk GPS?

Jawaban:
Haversine adalah formula matematika untuk menghitung jarak antara dua titik di
permukaan BOLA (bumi) berdasarkan koordinat lintang-bujur (latitude-longitude).

Mengapa tidak pakai Pythagoras biasa?
Pythagoras: jarak = sqrt((x2-x1)^2 + (y2-y1)^2)
Ini mengasumsikan bidang DATAR. Bumi MELENGKUNG. Untuk jarak yang cukup besar,
Pythagoras akan menghasilkan hasil yang tidak akurat.

Haversine mempertimbangkan kelengkungan bumi menggunakan fungsi trigonometri
(sin, cos, atan2) dan konstanta radius bumi (6.371.000 meter).

Implementasi di: SchoolSetting::calculateDistance(, , , )
Hasil: jarak dalam meter, dibandingkan dengan geofence_radius.

---

### Q8: Bagaimana keamanan sistem dari serangan spoofing GPS?

Jawaban:
Ini adalah KETERBATASAN yang perlu diakui dengan jujur.

GPS spoofing (memalsukan koordinat GPS via aplikasi seperti Fake GPS) bisa dilakukan
di smartphone. Sistem memiliki mitigasi parsial:
- Validasi akurasi GPS: jika akurasi buruk, absensi ditolak
- Namun, aplikasi fake GPS yang canggih bisa tetap mengirim akurasi yang "baik"

Untuk mencegah spoofing sepenuhnya butuh teknik lebih canggih yang BELUM diimplementasikan:
- Validasi jaringan WiFi sekolah (pastikan terhubung ke WiFi sekolah)
- Device fingerprinting
- Konfirmasi via foto selfie yang diverifikasi admin

Ini bisa dijadikan SARAN PENELITIAN LANJUTAN dalam bab kesimpulan skripsi.

---
### Q9: Mengapa Twilio dipilih untuk notifikasi WhatsApp?

Jawaban:
WhatsApp TIDAK memiliki API publik yang bisa langsung diakses developer.
Untuk mengirim pesan WA secara programatik, harus melalui approved business partner.

Twilio dipilih karena:
1. Provider terakreditasi WhatsApp Business API
2. Ada PHP SDK resmi (twilio/sdk) yang mudah diintegrasikan ke Laravel
3. Dokumentasi sangat lengkap dan jelas
4. Harga terjangkau (pay-per-message)
5. Ada Sandbox gratis untuk testing tanpa akun WA Business yang terverifikasi
   (developer kirim "join <kata>" ke nomor Twilio, lalu bisa terima pesan test)

---

### Q10: Bagaimana sistem menghindari double absensi?

Jawaban:
Ada DUA lapisan pencegahan berlapis:

Lapisan 1 - CONTROLLER (logika bisnis):
  Sebelum menyimpan, controller cek apakah sudah ada record attendance untuk hari ini:
  - Jika sudah ada check_in -> return error "Sudah absen masuk hari ini"
  - Jika sudah ada check_out -> return error "Sudah absen pulang hari ini"

Lapisan 2 - DATABASE (constraint):
  Tabel attendances punya constraint UNIQUE(nisn, date).
  Jika ada yang mencoba insert dua record untuk siswa yang sama di hari yang sama,
  database akan MENOLAK dengan error duplicate key - bahkan jika logika controller terlewat.

Database constraint adalah failsafe terakhir yang tidak bisa di-bypass.

---

### Q11: Apa bedanya admin dan operator?

Jawaban:
Dalam implementasi saat ini, admin dan operator memiliki akses yang SAMA.
Semua route admin menggunakan middleware 'role:admin,operator' yang memberi
akses kepada keduanya.

Perbedaannya saat ini lebih semantik (nama jabatan), tapi arsitekturnya SUDAH
DISIAPKAN untuk pengembangan lanjutan. Di masa depan, bisa:
- Operator dibatasi dari menghapus data (hanya admin yang bisa)
- Operator tidak bisa mengubah pengaturan sistem
- Admin bisa membuat/menghapus akun operator

---

### Q12: Apakah sistem ini bisa berjalan di HP (mobile)?

Jawaban:
Ya. Sistem dirancang responsive menggunakan TailwindCSS sehingga tampilan menyesuaikan
ukuran layar HP maupun desktop.

Halaman absensi (face scan) memang utamanya untuk HP karena butuh akses kamera.
Web browser smartphone modern (Chrome Android, Safari iOS) mendukung:
- Web camera access (via MediaDevices.getUserMedia API)
- GPS/Geolocation API
- Menjalankan face-api.js (berbasis TensorFlow.js) meski sedikit lebih lambat dari desktop

---

### Q13: Bagaimana data wajah disimpan? Apakah aman?

Jawaban:
Face descriptor (128 angka float) disimpan sebagai kolom JSON di database MySQL.
BUKAN foto, melainkan representasi MATEMATIS yang tidak bisa direkonstruksi kembali
menjadi foto wajah asli. Ini jauh lebih aman dari menyimpan foto.

Keamanan tambahan:
- Kolom face_descriptor ada dalam $hidden di model -> tidak terekspos di JSON API response
- Data hanya diakses server-side saat proses verifikasi
- Pengguna tidak bisa mengunduh atau melihat descriptor milik orang lain

---

### Q14: Bagaimana jika wajah tidak terdeteksi karena cahaya gelap?

Jawaban:
face-api.js memiliki ambang batas confidence untuk deteksi wajah (bukan hanya recognition).
Jika kamera tidak berhasil mendeteksi wajah dengan confidence yang cukup (misalnya
karena cahaya terlalu gelap atau wajah tertutup), proses TIDAK berlanjut ke tahap
perbandingan descriptor. Pengguna diminta memperbarui posisi atau pencahayaan.

Threshold 0.6 untuk recognition dipilih sebagai rekomendasi resmi face-api.js -
keseimbangan antara:
- Keketatan: tidak mudah tertipu foto atau wajah sangat mirip
- Kemudahan: toleransi terhadap variasi pencahayaan, sudut, ekspresi ringan

---

### Q15: Bagaimana proses import siswa dari Excel bekerja?

Jawaban:
Menggunakan library maatwebsite/excel dengan pola Import class:

1. Admin download template Excel kosong (header kolom sudah ada)
2. Admin isi data siswa sesuai format di file template
3. Admin upload file -> POST /admin/students/import-excel
4. Controller panggil: Excel::import(new StudentImport(), )
5. Class StudentImport (app/Imports/StudentImport.php) mengimplementasikan
   interface Maatwebsite yang membaca setiap baris dan menyimpan ke DB
6. Jika ada baris yang error (NISN sudah ada, format salah), sistem melaporkannya
   tanpa menggagalkan seluruh import (partial success)

---

### Q16: Apa itu migration dan kenapa penting?

Jawaban:
Migration adalah file PHP yang berisi perintah untuk MEMBUAT atau MENGUBAH
struktur tabel database. Setiap file diberi timestamp sebagai urutan eksekusi.

Manfaat utama:
1. VERSION CONTROL untuk database schema - seperti Git tapi untuk struktur database
2. TEAM COLLABORATION: developer baru cukup jalankan "php artisan migrate" untuk
   mendapat struktur database yang sama persis, tanpa berbagi file SQL manual
3. ROLLBACK: jika ada kesalahan, bisa di-undo dengan "php artisan migrate:rollback"
4. KONSISTENSI: environment development, staging, dan production punya struktur sama

---

### Q17: Mengapa menggunakan pola Singleton di SchoolSetting?

Jawaban:
SchoolSetting::getSettings() selalu mengambil satu record pertama dari tabel,
atau membuat record dengan nilai default jika belum ada sama sekali.

Ini adalah implementasi SINGLETON PATTERN - memastikan selalu ada tepat satu
sumber konfigurasi yang valid.

Alasannya: pengaturan sekolah (nama, lokasi GPS, jam masuk, radius geofence)
dibutuhkan di HAMPIR SETIAP request absensi. Jika tidak ada data settings,
sistem akan crash. Singleton mencegah hal ini dengan selalu menjamin tersedianya
konfigurasi, bahkan di instalasi fresh tanpa seeder.

---

### Q18: Kenapa ada tabel TeacherAttendance dan TeacherPermissionRequest terpisah?

Jawaban:
Keputusan desain untuk SEPARATION OF CONCERNS (pemisahan kepentingan) antara data
siswa dan guru. Meski strukturnya mirip, ada perbedaan kunci:

- Siswa diidentifikasi dengan NISN (varchar, bukan angka auto-increment)
- Guru diidentifikasi dengan ID (bigint auto-increment)

Jika disatukan dalam satu tabel:
- Kolom NISN atau teacher_id selalu NULL untuk salah satunya (confusing)
- Setiap query harus tambahkan filter "type = 'student'" atau "type = 'teacher'"
- Lebih sulit dibaca, lebih rawan bug

Pemisahan tabel membuat struktur lebih jelas, query lebih bersih, dan logika
lebih mudah dipahami.

---

### Q19: Apa itu Activity Log di sistem ini?

Jawaban:
Package spatie/laravel-activitylog mencatat aktivitas penting seperti:
- Siapa yang menyetujui/menolak izin
- Siapa yang mengubah pengaturan sekolah
- Siapa yang mendaftarkan wajah siswa baru
- dll

Log disimpan di tabel activity_log yang dibuat otomatis oleh package.
Ini penting untuk AUDIT TRAIL - bisa melacak siapa melakukan apa dan kapan.
Berguna untuk akuntabilitas, terutama di lingkungan sekolah di mana transparansi penting.

---

### Q20: Apa saja keterbatasan sistem yang perlu diakui?

Jawaban:
Keterbatasan yang perlu diakui dengan jujur di sidang:

1. GPS SPOOFING: Bisa dimanipulasi dengan aplikasi fake GPS. Mitigasi parsial ada
   (validasi akurasi), tapi tidak 100% aman.

2. FACE SPOOFING: Secara teori bisa ditipu dengan foto wajah berkualitas tinggi.
   Perlu LIVENESS DETECTION (deteksi gerakan/kedipan mata) untuk keamanan lebih.
   Ini TIDAK diimplementasikan dalam penelitian ini.

3. KETERGANTUNGAN INTERNET: Perlu koneksi internet untuk:
   - GPS yang akurat (A-GPS menggunakan internet untuk koreksi)
   - Notifikasi WhatsApp via Twilio
   - Mengunduh model face-api.js (jika tidak di-cache)

4. GPS DI DALAM GEDUNG: Sinyal GPS melemah di dalam gedung, radius geofence
   perlu disetel agak besar untuk mengakomodasi ini.

5. BIAYA TWILIO: Notifikasi WA berbayar per pesan setelah masa trial habis.
   Untuk sekolah besar dengan banyak siswa, biaya bisa signifikan.

6. PERFORMA face-api.js DI HP LAMA: HP dengan spesifikasi rendah mungkin
   mengalami lambat dalam memproses deteksi wajah.

Semua keterbatasan ini bisa dijadikan poin dalam BAB KESIMPULAN DAN SARAN.

---
## 10. ISTILAH TEKNIS PENTING

### Laravel & PHP

| Istilah              | Penjelasan Sederhana                                                         |
|----------------------|------------------------------------------------------------------------------|
| Framework            | Kerangka kerja dengan fungsi siap pakai. Seperti beli rumah prefab daripada  |
|                      | bangun dari batu bata - lebih cepat dan strukturnya sudah terbukti kuat      |
| Route                | "Peta jalan" aplikasi. Mendefinisikan: URL ini -> panggil fungsi ini          |
| Controller           | Berisi logika bisnis. Terima request, proses, minta data ke model, return view|
| Model                | Representasi tabel database dalam bentuk kelas PHP. Baca/tulis DB via PHP    |
| View (Blade)         | Template HTML+PHP. {{ $variable }} tampilkan data, @if/@foreach untuk logika |
| Migration            | Script mendefinisikan struktur tabel DB. Version control untuk database       |
| Seeder               | Script mengisi database dengan data awal (admin, konfigurasi default)         |
| Middleware           | "Penjaga pintu" yang dieksekusi SEBELUM request sampai ke controller          |
| Eloquent ORM         | Cara Laravel bicara dengan database. Konversi tabel DB menjadi objek PHP      |
| Dependency Injection | Beri "bahan" yang dibutuhkan kelas dari luar, bukan dibuat sendiri di dalam   |
|                      | Laravel melakukan ini otomatis di constructor controller                       |
| Accessor             | Method di model yang mengubah data sebelum ditampilkan. Misal:               |
|                      | getStatusLabelAttribute() ubah 'hadir' jadi 'Hadir' (label yang rapi)        |
| Scope                | Query bernama yang bisa dipanggil berulang. Student::active() = filter aktif  |
| Facade               | Cara panggil service Laravel dengan sintaks statis. Excel::download(), dll    |
| Mass Assignment      | Isi banyak kolom sekaligus dari array request. $fillable = whitelist kolom  |
| Foreign Key          | Kolom yang merujuk ke primary key tabel lain. Menjaga integritas data        |
| Cast                 | Konversi otomatis tipe data. 'face_descriptor' => 'array' otomatis konversi  |
|                      | JSON dari DB menjadi array PHP saat diakses                                  |
| Relationship         | Hubungan antar model. hasMany, belongsTo, hasOne dll untuk akses data relasi |
| Eager Loading        | Muat data relasi sekaligus via with(). Contoh: Student::with('class')->get() |
|                      | Mencegah N+1 query problem (query terpisah untuk setiap record)              |

### JavaScript & Frontend

| Istilah | Penjelasan Sederhana                                                            |
|---------|---------------------------------------------------------------------------------|
| CDN     | Content Delivery Network - server global yang menyimpan file library agar       |
|         | bisa diunduh cepat dari server terdekat                                         |
| AJAX    | Cara browser kirim request ke server di background tanpa me-reload halaman      |
| JSON    | Format data berbasis teks untuk pertukaran data antara browser dan server       |
| HMR     | Hot Module Replacement - fitur Vite: perubahan kode langsung terlihat di browser |
|         | tanpa perlu refresh manual selama development                                   |
| Bundle  | Menggabungkan banyak file JS/CSS menjadi satu file lebih kecil untuk pemuatan  |
| Minify  | Menghapus whitespace, komentar dari kode agar file lebih kecil (production)    |

### Konsep Keamanan

| Istilah            | Penjelasan Sederhana                                                         |
|--------------------|------------------------------------------------------------------------------|
| CSRF               | Cross-Site Request Forgery - serangan website jahat yang memanfaatkan cookie |
|                    | login kamu. Dicegah dengan token unik di setiap form POST                    |
| SQL Injection      | Menyisipkan kode SQL berbahaya dalam input form untuk manipulasi database.   |
|                    | Dicegah oleh Eloquent ORM (prepared statements otomatis)                     |
| Bcrypt             | Algoritma hashing satu arah untuk password. Tidak bisa di-decrypt             |
| Rate Limiting      | Batasi jumlah request dalam waktu tertentu. Cegah brute-force attack         |
| Prepared Statement | Teknik query yang pisahkan perintah SQL dan data input. Cegah SQL injection  |
| Spoofing           | Memalsukan data/identitas. GPS spoofing = palsukan koordinat lokasi          |
| Liveness Detection | Teknik pastikan wajah yang dipindai SUNGGUHAN (bukan foto). Belum ada di sini|
| Geofence           | Area virtual berbentuk lingkaran di peta. Sistem bereaksi saat masuk/keluar  |
| Audit Trail        | Rekam jejak siapa melakukan apa dan kapan. Untuk akuntabilitas               |
| Sanitization       | Membersihkan input dari karakter berbahaya sebelum diproses                  |

### Konsep Face Recognition

| Istilah           | Penjelasan Sederhana                                                          |
|-------------------|-------------------------------------------------------------------------------|
| Face Descriptor   | Array 128 angka float yang merepresentasikan "sidik jari" matematis wajah    |
| Euclidean Distance| Cara ukur "seberapa mirip" dua set angka. Digunakan bandingkan face descriptor|
| Threshold         | Batas nilai yang pisahkan "cocok" dan "tidak cocok". Di sistem: 0.6           |
| Neural Network    | Model matematika yang sudah dilatih mengenali pola. face-api.js pakai ini    |
| Pre-trained Model | Model yang SUDAH dilatih dengan jutaan data, siap pakai tanpa training ulang  |
| Confidence Score  | Nilai 0-1 yang menunjukkan seberapa yakin sistem pengenalan berhasil          |
| TensorFlow.js     | Library machine learning yang berjalan di browser JS. Dasar dari face-api.js |
| Face Detection    | Menentukan APAKAH ada wajah di frame kamera (bisa ada banyak)                |
| Face Recognition  | Menentukan SIAPA wajah yang terdeteksi (cocok dengan database siapa)         |

### Konsep Arsitektur

| Istilah              | Penjelasan Sederhana                                                         |
|----------------------|------------------------------------------------------------------------------|
| MVC                  | Model-View-Controller. Pola arsitektur pemisahan tanggung jawab kode         |
| Singleton Pattern    | Pastikan hanya ada satu instance dari sebuah kelas. SchoolSetting pakai ini  |
| Service Layer        | Kelas khusus untuk logika yang tidak tepat di controller atau model.         |
|                      | WhatsAppService adalah contohnya                                             |
| Repository Pattern   | Lapisan abstraksi antara controller dan model (tidak dipakai di project ini) |
| Separation of Concerns| Prinsip: setiap bagian kode punya tanggung jawab yang jelas dan terfokus   |
| DRY (Don't Repeat Yourself)| Jangan tulis logika yang sama di banyak tempat - buat fungsi/method  |
| Client-side          | Berjalan di browser pengguna. face-api.js berjalan client-side               |
| Server-side          | Berjalan di server. PHP/Laravel berjalan server-side                         |
| REST API             | Gaya desain API menggunakan HTTP methods (GET, POST, PUT, DELETE)            |

---

Dokumen ini dibuat pada: Juli 2026
Berdasarkan analisis kode project SmartAbsen di c:\laragon\www\smartabsen

=============================================================================
TIPS SIDANG:
Saat menjawab pertanyaan, selalu sambungkan jawaban teknis dengan:
1. MASALAH NYATA yang dipecahkan
2. KEPUTUSAN DESAIN yang mendasarinya
3. KETERBATASAN yang ada dan SARAN ke depan

Penguji tidak hanya menilai apakah kamu tahu cara kerjanya, tapi juga apakah
kamu memahami MENGAPA sistem dirancang seperti ini.

Jika tidak tahu jawaban: "Saya perlu mengkaji lebih dalam, namun berdasarkan
pemahaman saya..." lebih baik daripada mengarang jawaban yang salah.
=============================================================================
