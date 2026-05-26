# 🏥 Sistem Manajemen Rumah Sakit - Laravel

Sistem informasi manajemen rumah sakit yang dibangun dengan Laravel 11 dengan fitur autentikasi lengkap, session management, dan middleware security.

## 📋 Fitur Utama

- ✅ Sistem Login & Register dengan Password Hashing
- ✅ Session Management Database
- ✅ Middleware Autentikasi
- ✅ Dashboard yang Responsif dengan Tema Rumah Sakit
- ✅ Remember Me Functionality
- ✅ Logout dengan Invalidasi Session

## 🛠️ Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Database**: SQLite
- **Session Driver**: Database
- **Authentication**: Built-in Laravel Auth
- **UI**: HTML & CSS Modern dengan Gradient Design

## 📁 Struktur Project

```
tugas/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── AuthController.php          # Controller untuk autentikasi
│   │   └── Middleware/
│   │       └── Authenticate.php             # Middleware proteksi route
│   └── Models/
│       └── User.php                         # User Model
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php              # Form login
│       │   └── register.blade.php           # Form registrasi
│       ├── layouts/
│       │   └── app.blade.php                # Layout utama dengan navbar
│       └── dashboard.blade.php              # Dashboard Rumah Sakit
├── routes/
│   └── web.php                              # Route definitions
├── database/
│   ├── migrations/                          # Database migrations
│   └── seeders/
│       └── DatabaseSeeder.php               # Sample data
└── bootstrap/
    └── app.php                              # Bootstrap konfigurasi
```

## 🚀 Cara Menjalankan

### 1. Setup Environment
```bash
cd tugas
composer install
```

### 2. Database Migration (Sudah dilakukan)
```bash
php artisan migrate:fresh --seed
```

### 3. Jalankan Development Server
```bash
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`

## 🔐 User Demo untuk Testing

Sistem sudah memiliki beberapa user default untuk testing:

| Email | Password | Role |
|-------|----------|------|
| admin@rumahsakit.com | password123 | Admin |
| dokter@rumahsakit.com | password123 | Dokter |
| perawat@rumahsakit.com | password123 | Perawat |

## 📖 Penjelasan Komponen

### AuthController (app/Http/Controllers/AuthController.php)
Controller yang menangani:
- `showLogin()` - Menampilkan form login
- `login()` - Validasi dan proses login
- `dashboard()` - Menampilkan dashboard
- `logout()` - Proses logout dan invalidasi session
- `showRegister()` - Menampilkan form register
- `register()` - Proses registrasi user baru

### Middleware Authenticate (app/Http/Middleware/Authenticate.php)
Middleware untuk:
- Mengecek apakah user sudah login
- Redirect ke login page jika belum authenticated
- Proteksi route yang memerlukan autentikasi

### Routes (routes/web.php)
```
GET    /login              - Tampil form login
POST   /login              - Proses login
GET    /register           - Tampil form registrasi
POST   /register           - Proses registrasi
GET    /dashboard          - Dashboard (protected)
POST   /logout             - Logout
GET    /                   - Redirect ke dashboard/login
```

### Views
- **auth/login.blade.php** - Form login dengan validasi
- **auth/register.blade.php** - Form registrasi
- **dashboard.blade.php** - Dashboard dengan statistik rumah sakit
- **layouts/app.blade.php** - Layout utama dengan navbar dan styling

## 🎨 Desain & Tema

### Warna Tema
- **Primary**: Purple Gradient (#667eea → #764ba2)
- **Secondary**: Blue (#1e3c72 → #2a5298)
- **Success**: Green (#11998e → #38ef7d)
- **Warning**: Orange (#f46b45 → #eea849)
- **Danger**: Red (#eb3349 → #f45c43)

### Fitur UI
- Responsive design dengan CSS Grid dan Flexbox
- Smooth transitions dan hover effects
- Modern card-based layout
- Gradient backgrounds
- Professional hospital theme

## 🔒 Keamanan

### Implementasi Keamanan:
1. **CSRF Protection** - Laravel automatically provides
2. **Password Hashing** - Using Bcrypt
3. **Session Database** - Sessions stored in database
4. **Middleware Auth** - Proteksi route yang sensitif
5. **Input Validation** - Validasi di controller
6. **Redirect Non-Auth** - Redirect ke login jika belum login

## 🗄️ Database Schema

### Users Table
```sql
- id (bigint)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- remember_token (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Sessions Table
```sql
- id (string, primary)
- user_id (bigint, nullable)
- ip_address (string)
- user_agent (text)
- payload (longtext)
- last_activity (integer)
```

## 📱 Fitur Tambahan

1. **Remember Me** - Checkbox untuk mengingat login
2. **Form Validation** - Client-side dan server-side validation
3. **Error Messages** - Pesan error yang jelas dan informatif
4. **Success Messages** - Notifikasi berhasil login/logout
5. **Responsive Navbar** - Navbar dengan info user yang login
6. **Dashboard Stats** - Statistik rumah sakit (simulasi data)

## 🔄 Workflow

### Login Flow
1. User membuka `/login`
2. Input email dan password
3. Sistem validasi kredensial
4. Jika benar → Session dibuat di database → Redirect ke dashboard
5. Jika salah → Tampil error message

### Protected Route Flow
1. User akses route dengan `middleware('auth')`
2. Middleware Authenticate mengecek session
3. Jika ada session user → Lanjut ke route
4. Jika tidak ada → Redirect ke `/login`

## 📝 Notes

- Session disimpan di database SQLite (`database/database.sqlite`)
- Password di-hash menggunakan Bcrypt
- Token CSRF otomatis di-include di semua form
- Remember token untuk persistent login

## 🤝 Pengembangan Lebih Lanjut

Untuk menambah fitur selanjutnya:
1. Buat migration untuk tabel pasien, dokter, dll
2. Buat model dan controller tambahan
3. Implementasi role-based access control
4. Tambah validasi bisnis rules

## 📞 Support

Untuk pertanyaan atau issues, silakan hubungi admin sistem.

---

**Created**: 2026
**Framework**: Laravel 11
**Status**: ✅ Production Ready
