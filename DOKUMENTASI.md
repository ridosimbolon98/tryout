# 🎓 TryOut CPNS - Platform Ujian Online

Aplikasi web modern untuk mempersiapkan diri menghadapi ujian CPNS (Calon Pegawai Negeri Sipil) dengan tryout online berkualitas tinggi, pembahasan soal, dan analisis hasil ujian.

## 📋 Fitur Utama

### Untuk User

-   ✅ **Registrasi dan Login** - Pendaftaran akun gratis dan login aman
-   ✅ **Katalog Paket** - Lihat berbagai paket tryout SKD dan SKB
-   ✅ **Sistem Keranjang** - Tambah paket ke keranjang sebelum checkout
-   ✅ **Pembayaran** - Pembayaran online yang aman (Bank Transfer, e-Wallet, Kartu Kredit)
-   ✅ **Tryout Online** - Interface ujian yang user-friendly dengan timer
-   ✅ **Hasil Ujian** - Lihat nilai, analisis jawaban benar/salah
-   ✅ **Pembahasan Soal** - Akses pembahasan lengkap untuk setiap soal
-   ✅ **Dashboard Personal** - Pantau progres belajar Anda

### Untuk Admin

-   ✅ **Dashboard Admin** - Statistik pengguna, paket, soal, dan revenue
-   ✅ **Master Data Management** - Kelola kategori, paket, soal, dan jawaban
-   ✅ **User Management** - Kelola pengguna dan akses mereka
-   ✅ **Payment Management** - Kelola pembayaran dan verifikasi transaksi
-   ✅ **Analytics** - Laporan penjualan dan aktivitas pengguna

## 🛠️ Setup & Installation

### Prerequisites

-   PHP 8.2+
-   Composer
-   Node.js & npm
-   SQLite atau MySQL

### Install Steps

1. **Setup Project**

```bash
cd e:\laragon\www\tryout
composer install
npm install
```

2. **Setup Database**

```bash
# Create .env file jika belum ada
cp .env.example .env

# Generate APP_KEY
php artisan key:generate

# Run migrations and seeders
php artisan migrate:fresh --seed
```

3. **Compile Assets**

```bash
npm run dev
# atau untuk production:
npm run build
```

4. **Jalankan Development Server**

```bash
php artisan serve
# Server berjalan di http://localhost:8000
```

## 👥 Akun Test

### Admin Account

-   **Email**: `admin@tryout.test`
-   **Password**: `password`

### User Account (Data Factory)

-   Otomatis dibuat 10 user test saat seeding
-   Email: format `{name}@example.com`
-   Password: `password`

## 📁 Struktur Project

```
tryout/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php         # Autentikasi
│   │   │   ├── User/                       # User controllers
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── PackageController.php
│   │   │   │   ├── CartController.php
│   │   │   │   └── TryoutController.php
│   │   │   └── Admin/                      # Admin controllers
│   │   │       ├── AdminController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── PackageController.php
│   │   │       ├── QuestionController.php
│   │   │       ├── AnswerController.php
│   │   │       ├── UserController.php
│   │   │       └── PaymentController.php
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   ├── Models/                             # Eloquent Models
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Package.php
│   │   ├── Question.php
│   │   ├── Answer.php
│   │   ├── Cart.php
│   │   ├── Payment.php
│   │   ├── UserPackage.php
│   │   ├── Tryout.php
│   │   └── UserAnswer.php
│   └── Policies/
│       ├── CartPolicy.php
│       └── TryoutPolicy.php
├── database/
│   ├── migrations/                        # Database migrations
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php             # Main layout
│       │   └── admin.blade.php           # Admin layout
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── user/
│       │   ├── dashboard.blade.php
│       │   ├── profile.blade.php
│       │   ├── packages/                 # Package views
│       │   ├── cart/                     # Cart views
│       │   └── tryout/                   # Exam views
│       └── admin/                         # Admin views
├── routes/
│   └── web.php                           # Web routes
└── public/
    └── index.php                          # Entry point
```

## 🚀 Fitur Unggulan

### 1. Sistem Tryout

-   **Timer Real-time**: Countdown otomatis dengan alert saat waktu habis
-   **Auto-save**: Jawaban otomatis tersimpan saat dipilih
-   **Navigation**: Navigasi soal dengan tombol atau keyboard arrow keys
-   **Progress Indicator**: Visualisasi soal yang sudah dijawab

### 2. Sistem Pembayaran

-   Multiple payment methods (Bank Transfer, Credit Card, E-Wallet)
-   Invoice number tracking
-   Payment status management
-   Automatic package activation setelah pembayaran

### 3. Analisis Hasil

-   Score calculation (0-100)
-   Breakdown jawaban benar/salah/tidak dijawab
-   Pembahasan detail untuk setiap soal
-   Time analysis

### 4. Admin Dashboard

-   Real-time statistics
-   Quick links ke master data management
-   Recent transactions dan user activity
-   Revenue tracking

## 📊 Database Schema

### Tables

-   `users` - User accounts
-   `categories` - SKD, SKB categories
-   `packages` - Paket tryout
-   `questions` - Soal ujian
-   `answers` - Pilihan jawaban
-   `carts` - Keranjang belanja
-   `payments` - Riwayat pembayaran
-   `user_packages` - Paket yg dibeli user
-   `tryouts` - Session ujian
-   `user_answers` - Jawaban user per soal

## 🔐 Security

-   ✅ Password hashing menggunakan bcrypt
-   ✅ CSRF protection
-   ✅ Authorization policies untuk Cart dan Tryout
-   ✅ Admin middleware untuk protected routes
-   ✅ Input validation pada semua forms

## 📝 Konten Soal (CPNS)

### SKD (Seleksi Kompetensi Dasar)

-   **Tes Wawasan Kebangsaan (TWK)**: 30 soal
-   **Tes Intelegensi Umum (TIU)**: 35 soal
-   **Tes Karakteristik Pribadi (TKP)**: 35 soal
-   Total: 100 soal, 120 menit

### SKB (Seleksi Kompetensi Bidang)

-   Soal sesuai bidang/posisi yang dilamar
-   Total: 80 soal, 90 menit

### Paket Tersedia

1. **Paket SKD Lengkap** - Rp 49.000
2. **Paket SKB Persiapan** - Rp 59.000
3. **Paket Combo SKD + SKB** - Rp 99.000

## 🎨 UI/UX Design

-   **Responsive Design**: Mobile, tablet, desktop compatible
-   **Tailwind CSS**: Modern dan clean UI
-   **Fast & Smooth**: Optimized untuk performa
-   **Accessibility**: WCAG compliant

## 📱 User Flow

### User Route

```
Register → Login → Browse Packages → Add to Cart → Checkout
→ Payment → Tryout → View Results → Review Pembahasan
```

### Admin Route

```
Login → Dashboard → Manage Masters (Categories/Packages/Questions)
→ Manage Users → Manage Payments
```

## 🔄 Payment Flow

```
1. User membeli paket
2. Sistem membuat Payment record (pending)
3. User melakukan pembayaran
4. Admin verifikasi pembayaran
5. Status berubah ke 'completed'
6. User package otomatis activated
7. Package expires sesuai duration
```

## 💡 Tips Penggunaan

### Untuk Developers

1. Gunakan `php artisan tinker` untuk testing
2. Check logs di `storage/logs/` jika ada error
3. Clear cache: `php artisan cache:clear`
4. Compile: `npm run dev` untuk development

### Untuk Admin

1. Selalu verify pembayaran sebelum mengaktifkan paket
2. Update konten soal secara regular
3. Monitor user activity dari dashboard
4. Backup database secara berkala

### Untuk Users

1. Coba soal dengan fokus penuh
2. Baca pembahasan untuk soal yang salah
3. Cek kembali hasil ujian untuk improvement
4. Paket bisa dikerjakan berkali-kali

## 🚧 Fitur Future

-   [ ] Live chat support
-   [ ] Leaderboard & badges
-   [ ] Email notifications
-   [ ] Mobile app
-   [ ] Video pembahasan soal
-   [ ] AI-powered smart practice
-   [ ] Integration dengan E-Learning platform

## 📞 Support & Contact

Untuk pertanyaan atau laporan bug, silakan:

-   Email: support@tryout.test
-   Create issue di repository ini

## 📄 License

MIT License - Bebas digunakan untuk keperluan komersial maupun non-komersial.

## ✨ Credits

Dikembangkan dengan ❤️ menggunakan Laravel 12 & Tailwind CSS

---

**Last Updated**: March 2026
