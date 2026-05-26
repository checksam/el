# 🧪 Testing Guide - Sistem Rumah Sakit

Panduan lengkap untuk testing sistem login dan autentikasi.

## ✅ Pre-Testing Checklist

- [x] Database sudah di-migrate
- [x] Seeder sudah dijalankan  
- [x] Development server siap dijalankan
- [x] User demo sudah dibuat

## 🚀 Cara Menjalankan Server

```bash
cd "c:\abrisyam\New folder\tugas"
php artisan serve
```

Akses di: **http://localhost:8000**

## 📋 Test Scenarios

### 1️⃣ Test Login Page
**Objective**: Memastikan halaman login accessible

**Steps**:
1. Buka `http://localhost:8000/login`
2. Verifikasi form login ditampilkan dengan benar
3. Verifikasi ada link "Daftar di sini" menuju halaman register
4. Verifikasi styling dengan tema rumah sakit muncul

**Expected Result**: ✅ Login page tampil dengan sempurna

---

### 2️⃣ Test Login dengan Kredensial Benar
**Objective**: Login berhasil dengan kredensial valid

**Steps**:
1. Buka `http://localhost:8000/login`
2. Masukkan:
   - Email: `admin@rumahsakit.com`
   - Password: `password123`
3. Klik tombol "Login"

**Expected Result**: 
✅ Redirect ke dashboard  
✅ Tampil pesan sukses "Selamat datang di Sistem Rumah Sakit!"  
✅ Navbar menampilkan "Selamat datang, Admin Rumah Sakit"  
✅ Session tersimpan di database

---

### 3️⃣ Test Login dengan Kredensial Salah
**Objective**: Login gagal dengan password salah

**Steps**:
1. Buka `http://localhost:8000/login`
2. Masukkan:
   - Email: `admin@rumahsakit.com`
   - Password: `salahpassword`
3. Klik tombol "Login"

**Expected Result**: 
✅ Tetap di halaman login  
✅ Tampil error message "Email atau password salah."  
✅ Email field tetap terisi, password kosong

---

### 4️⃣ Test Dashboard Access (Protected Route)
**Objective**: Dashboard hanya accessible jika sudah login

**Steps**:
1. Logout terlebih dahulu (jika sedang login)
2. Buka `http://localhost:8000/dashboard`

**Expected Result**: 
✅ Redirect ke login page  
✅ Tidak bisa akses dashboard tanpa login

---

### 5️⃣ Test Dashboard Setelah Login
**Objective**: Tampilkan dashboard dengan benar setelah login

**Steps**:
1. Login dengan `admin@rumahsakit.com` / `password123`
2. Verifikasi konten dashboard

**Expected Result**: 
✅ Header "Selamat Datang di Sistem Rumah Sakit"  
✅ Statistik ditampilkan (150 Pasien, 42 Dokter, dll)  
✅ Menu grid dengan 6 item menu utama  
✅ Informasi penting rumah sakit  
✅ Informasi akun user  
✅ Navbar dengan nama user dan tombol logout

---

### 6️⃣ Test Logout
**Objective**: Logout dan session dihapus

**Steps**:
1. Sudah login di dashboard
2. Klik tombol "Logout" di navbar
3. Coba akses `/dashboard` kembali

**Expected Result**: 
✅ Redirect ke login page  
✅ Tampil pesan sukses "Anda telah berhasil logout."  
✅ Session dihapus dari database

---

### 7️⃣ Test Register Page
**Objective**: Tampil halaman registrasi

**Steps**:
1. Buka `http://localhost:8000/register`
2. Verifikasi form register

**Expected Result**: 
✅ Form register tampil  
✅ Ada 4 field input (Nama, Email, Password, Konfirmasi)  
✅ Ada link "Login di sini" menuju halaman login

---

### 8️⃣ Test Register User Baru
**Objective**: Registrasi user baru berhasil

**Steps**:
1. Buka `http://localhost:8000/register`
2. Masukkan:
   - Nama: `Pasien Baru`
   - Email: `pasien@example.com`
   - Password: `password123`
   - Konfirmasi: `password123`
3. Klik tombol "Daftar"

**Expected Result**: 
✅ Redirect ke dashboard  
✅ Tampil pesan "Akun berhasil dibuat! Selamat datang."  
✅ User langsung ter-login  
✅ Navbar menampilkan "Selamat datang, Pasien Baru"

---

### 9️⃣ Test Register dengan Email Duplikat
**Objective**: Registrasi gagal jika email sudah ada

**Steps**:
1. Buka `/logout` terlebih dahulu
2. Buka `http://localhost:8000/register`
3. Masukkan email: `admin@rumahsakit.com` (sudah exist)
4. Klik "Daftar"

**Expected Result**: 
✅ Tampil error "Email sudah digunakan"  
✅ Tetap di halaman register

---

### 🔟 Test Remember Me
**Objective**: Cookie persisten untuk remember me

**Steps**:
1. Login dengan:
   - Email: `dokter@rumahsakit.com`
   - Password: `password123`
   - ✅ Centang "Ingat saya"
2. Close browser
3. Buka browser kembali
4. Akses `http://localhost:8000/dashboard`

**Expected Result**: 
✅ Tetap ter-login tanpa input ulang  
✅ Cookie "remember_token" tersimpan

---

### 1️⃣1️⃣ Test Redirect Root Path
**Objective**: Root path redirect ke dashboard jika login

**Steps**:
1. Login dengan user apapun
2. Buka `http://localhost:8000`
3. Logout
4. Buka `http://localhost:8000` lagi

**Expected Result**: 
✅ Saat login: redirect ke dashboard  
✅ Saat logout: redirect ke login

---

### 1️⃣2️⃣ Test Middleware Auth
**Objective**: Middleware melindungi route

**Steps**:
1. Logout (atau buka incognito window)
2. Coba akses langsung ke:
   - `http://localhost:8000/dashboard`
   - `http://localhost:8000/logout`

**Expected Result**: 
✅ Semua redirect ke login page  
✅ Middleware berfungsi dengan baik

---

## 🎯 Test dengan User Lain

Coba semua test di atas dengan user:
- `perawat@rumahsakit.com` / `password123`
- Atau user yang baru dibuat melalui register

**Expected Result**: 
✅ Semua flow bekerja sama untuk setiap user

---

## 🔍 Database Verification

### Check Users Table
```bash
php artisan tinker
>>> App\Models\User::all()
```

### Check Sessions Table
```bash
>>> DB::table('sessions')->get()
```

### Check Specific Session
```bash
>>> DB::table('sessions')->where('user_id', 1)->get()
```

---

## 📊 Performance Testing

1. **Login Speed**: Harusnya < 1 detik
2. **Dashboard Load**: Harusnya < 2 detik
3. **Register Speed**: Harusnya < 1 detik

---

## ⚠️ Known Issues & Fixes

### Issue: Session tidak tersimpan
**Fix**: Pastikan `SESSION_DRIVER=database` di .env

### Issue: Password tidak ter-hash
**Fix**: Sudah menggunakan `Hash::make()` di controller

### Issue: Middleware tidak bekerja
**Fix**: Sudah terdaftar di `bootstrap/app.php`

---

## ✨ Testing Completed!

Ketika semua test scenarios sudah passed:
- ✅ Sistem Login berfungsi sempurna
- ✅ Session management bekerja
- ✅ Middleware autentikasi aktif
- ✅ Dashboard accessible hanya untuk user login
- ✅ Tema Rumah Sakit ditampilkan dengan baik

**Status**: 🟢 READY FOR PRODUCTION

---

**Last Updated**: 2026-05-26  
**Tester**: QA Team
