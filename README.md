# 📷 Absensi QR - Sistem Absensi Mahasiswa Berbasis QR Code

**Absensi QR** adalah aplikasi berbasis web yang dirancang untuk memudahkan proses absensi mahasiswa menggunakan QR Code. Sistem ini mendukung dua peran utama: **Admin** dan **Mahasiswa**, serta menyediakan fitur manajemen akun, rekap kehadiran, izin dengan bukti, dan sistem absensi manual jika diperlukan.

---

## 🚀 Fitur Unggulan

### 👨‍💼 Fitur Admin
- 🔑 Login Admin
- 👥 Manajemen Akun Mahasiswa (Tambah, Edit, Hapus)
- 📷 Scan QR Code Mahasiswa
- 📝 Absensi Manual
- 📊 Rekap Kehadiran (dengan Filter Tanggal & Export Excel)
- 📩 Verifikasi Izin Mahasiswa (Setujui / Tolak)

### 🎓 Fitur Mahasiswa
- 🔑 Login Mahasiswa
- 📄 Tampilkan QR Code Pribadi (untuk keperluan scan admin)
- 🔒 Ganti Password Sendiri
- 📥 Ajukan Izin (Upload Bukti)
- 📚 Lihat Riwayat Absensi

---

## 🛠️ Teknologi yang Digunakan

| Bagian       | Teknologi                        |
|--------------|----------------------------------|
| Frontend     | HTML, CSS, Bootstrap 5           |
| Backend      | PHP                              |
| Database     | MySQL                            |
| QR Code Gen  | [PHP QR Code (Manual)](http://phpqrcode.sourceforge.net/) |
| Auth         | Native PHP Session               |

---

## 🧱 Struktur Folder Penting

absensi-qr/
│
├── admin/ # Halaman khusus admin
│ ├── index.php
│ ├── akun.php
│ ├── scan.php
│ ├── rekap.php
│ └── izin-list.php
│
├── mahasiswa/ # Halaman khusus mahasiswa
│ ├── index.php
│ ├── scan.php
│ ├── izin.php
│ ├── riwayat.php
│ └── ganti-password.php
│
├── includes/ # File pendukung
│ ├── db.php
│ ├── auth.php
│ └── phpqrcode/
│
├── assets/
│ ├── css/
│ │ └── style.css
│ └── img/
│ └── watermark.png (opsional)
│
├── database.sql # File SQL untuk import struktur database
└── README.md


2. Buat Database:

    Buat database baru, misal: absensi_qr

    Import file database.sql via phpMyAdmin atau terminal


3. Sesuaikan Koneksi DB:

    - Buka includes/db.php dan ubah sesuai konfigurasi lokal:
    php
        $conn = new mysqli("localhost", "root", "", "absensi_qr");

4. QR Code:

    - Pastikan folder includes/phpqrcode/ sudah lengkap

Tidak perlu Composer / Internet karena pakai versi manual

5. Login Akun

   - Admin:
        - Username: admin
        - Password: admin123 (ubah sesuai isi database)
    - Mahasiswa: gunakan username & password dari users table

🔐 Keamanan

    - Password di-hash dengan password_hash()
    - Session authentication untuk admin & mahasiswa
    - Upload file validasi aman (izin bukti)

🙌 Kontributor

    💻 Muhammad Ilyas Ramadhan Syarif (312310055) – Pengembang
    📚 Proyek Tugas Individu - Universitas Pelita Bangsa
    📅 Tahun: 2025

📜 Lisensi
Proyek ini dibuat untuk keperluan akademik. Silakan digunakan untuk pembelajaran, dengan tetap mencantumkan sumber.