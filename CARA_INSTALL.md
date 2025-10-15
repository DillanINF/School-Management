# 🚀 CARA INSTALL - MUDAH & CEPAT!

## ✅ Langkah 1: Buka Browser
1. Buka browser (Chrome/Firefox)
2. Ketik di address bar: `http://localhost/native/setup_database.php`
3. Tekan ENTER

## ✅ Langkah 2: Tunggu Proses Setup
- Script akan otomatis membuat semua tabel database
- Tunggu sampai muncul "SETUP BERHASIL!" (warna hijau)
- Semua tabel akan dibuat otomatis

## ✅ Langkah 3: Login
1. Klik tombol **"GO TO LOGIN PAGE"**
2. Atau buka: `http://localhost/native`
3. Login dengan:
   - **Email**: `admin@school.com`
   - **Password**: `admin123`

## ✅ Selesai!
Dashboard akan terbuka dan sistem siap digunakan!

---

## 🔧 Jika Ada Masalah

### Problem: "Setup sudah selesai"
**Solusi**: 
- Hapus file `setup_done.txt` di folder `d:\laragon\www\native\`
- Refresh halaman setup_database.php

### Problem: "Can't connect to database"
**Solusi**:
1. Pastikan Laragon sudah running (MySQL hijau)
2. Buka `config/database.php`
3. Cek credentials:
   ```php
   private $host = "localhost";
   private $db_name = "school_management";
   private $username = "root";
   private $password = "";
   ```

### Problem: Database "school_management" not found
**Solusi**:
1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik "New" di sidebar
3. Database name: `school_management`
4. Collation: `utf8mb4_general_ci`
5. Klik "Create"
6. Ulangi setup: `http://localhost/native/setup_database.php`

---

## 📊 Yang Akan Dibuat Otomatis

Script `setup_database.php` akan membuat:

✅ 16 tabel database:
- users (login)
- students (siswa)
- teachers (guru)
- parents (orang tua)
- classes (kelas)
- class_students (enroll siswa)
- subjects (mata pelajaran)
- attendance (absensi)
- academic_years (tahun ajaran)
- fee_types (jenis biaya)
- fee_assignments (tagihan)
- fee_payments (pembayaran)
- announcements (pengumuman)
- events (acara)
- books (buku perpustakaan)
- book_issues (peminjaman buku)

✅ Data awal:
- Admin user
- Academic year 2024-2025
- Sample subjects (Math, English, Science, History)

---

## 🎯 Fitur Yang Sudah Bisa Digunakan

Setelah setup selesai, fitur ini langsung bisa dipakai:

### 📊 Dashboard
- Statistik real-time
- Quick actions
- Pengumuman & Events

### 👨‍🎓 Students
- List semua siswa
- Tambah siswa baru
- Edit & delete siswa
- Search siswa

### 👨‍🏫 Teachers
- List guru
- Tambah guru baru
- Profile guru

### 🏫 Classes
- Daftar kelas
- Info kelas & enrollment

### ✅ Attendance
- Mark attendance harian
- View attendance
- Laporan kehadiran

### 💰 Fees
- Collect fees
- View pending fees
- Payment history

### 📚 Library
- Daftar buku
- Tambah buku
- Issue & return

### 📢 Communication
- Announcements
- Events calendar

### 📊 Reports
- Student reports
- Attendance reports
- Statistics

---

## 🆘 Butuh Bantuan?

Jika masih ada error:
1. Screenshot error message
2. Check console browser (F12)
3. Check PHP error log di Laragon

---

**Sistem siap digunakan! Happy managing! 🎉**
