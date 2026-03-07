# 🎯 Aplikasi Tryout CPNS

Platform pembelajaran dan simulasi ujian **Calon Pegawai Negeri Sipil (CPNS)** yang komprehensif dengan **bank soal 180+ pertanyaan**, sistem pembayaran, dan dashboard admin.

## 🚀 Mulai Cepat

### 1. Jalankan Aplikasi

```bash
cd e:\laragon\www\tryout
php artisan serve
```

Akses di: **http://localhost:8000**

### 2. Akun Testing

**User Biasa:**

-   Buat akun baru via `/register`
-   Atau gunakan salah satu test user yang sudah ada

**Admin:**

-   Email: `admin@tryout.test`
-   Sandi: `password`
-   Akses: http://localhost:8000/admin

### 3. Alur Testing User

1. 📝 **Registrasi** → `/register`
2. 📦 **Belanja Paket** → Browse packages di homepage
3. 🛒 **Keranjang** → Lihat cart & checkout
4. 💳 **Pembayaran** → Auto-complete (demo)
5. 📝 **Ujian** → Start tryout & jawab soal
6. 📊 **Hasil** → Lihat score & pembahasan

## 📚 Fitur Utama

### Untuk User

-   ✅ Registrasi & Login
-   ✅ 3 Paket Tryout (SKD/SKB)
-   ✅ Shopping Cart + Checkout
-   ✅ **Pembayaran dengan Midtrans** (Bank Transfer, Kartu Kredit, E-Wallet)
-   ✅ Ujian dengan Timer Real-time
-   ✅ Auto-save Jawaban
-   ✅ Hasil & Pembahasan
-   ✅ Multiple Attempts

### Untuk Admin

-   ✅ Dashboard dengan Statistik
-   ✅ Master Kategori/Paket/Soal
-   ✅ Manajemen User & Pembayaran
-   ✅ Analytics & Reports

## 📖 Dokumentasi Lengkap

-   **[DOKUMENTASI.md](DOKUMENTASI.md)** - Dokumentasi teknis lengkap
-   **[QUICK_START.md](QUICK_START.md)** - Panduan setup langkah-demi-langkah
-   **[FITUR.md](FITUR.md)** - Daftar lengkap fitur & checklist testing
-   **[MIDTRANS_SETUP.md](MIDTRANS_SETUP.md)** - Panduan integrasi payment gateway Midtrans

## 🔧 Setup (Jika Fresh Install)

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Database
php artisan migrate:fresh --seed

# 4. Build assets
npm run build
# atau untuk development: npm run dev

# 5. Serve
php artisan serve
```

## 🏗️ Teknologi

| Layer          | Technology                     |
| -------------- | ------------------------------ |
| Backend        | Laravel 12, PHP 8.2+           |
| Frontend       | Blade, Tailwind CSS, Alpine.js |
| Database       | SQLite/MySQL                   |
| Authentication | Laravel Auth                   |

## 📋 Bank Soal

-   **SKD**: 100 soal + pembahasan
-   **SKB**: 80 soal + pembahasan
-   **Total**: 180+ pertanyaan siap ujian
-   **Format**: Multiple choice (A-E)

## 🎨 UI/UX

-   📱 Responsive (mobile-first)
-   🎨 Modern Tailwind CSS design
-   ⚡ Smooth animations & transitions
-   🔒 Secure & accessible

## 🔐 Keamanan

-   ✅ Password hashing (bcrypt)
-   ✅ CSRF protection
-   ✅ Authorization policies
-   ✅ Role-based access control
-   ✅ Input validation & sanitization

## 📞 Support

Setiap file di dokumentasi mencakup:

-   Troubleshooting section
-   Common issues & solutions
-   FAQ
-   Development tips

## 📝 Catatan Penting

> **Demo Mode**: Gunakan Sandbox Midtrans untuk testing tanpa transaksi real
>
> **Development**: Semua features berjalan di SQLite lokal dengan payment gateway Midtrans
>
> **Production**: Upgrade ke Midtrans Production Keys dan MySQL database

> **Payment Gateway**: Midtrans sudah terintegrasi! Lihat [MIDTRANS_SETUP.md](MIDTRANS_SETUP.md) untuk konfigurasi credentials

## 🎯 Status Aplikasi

```
✅ Frontend        - Selesai (55+ views)
✅ Backend         - Selesai (13 controllers)
✅ Database        - Selesai (10 tables)
✅ Authentication  - Selesai
✅ Ujian           - Selesai (180+ questions)
✅ Admin Panel     - Selesai (7 CRUD modules)
✅ Payment         - Selesai (Midtrans integration)
✅ Documentation   - Selesai (6000+ words)
```

## 🔄 Alur User (Visualisasi)

```
Register → Login → Browse Packages → Add to Cart →
Checkout → Payment (Auto) → Access Package →
Start Exam → Answer Questions (Auto-save) →
Finish → View Results → See Pembahasan → Retry?
```

## 👨‍💻 Dikembangkan dengan ♥️

Aplikasi ini dikembangkan sebagai solusi lengkap untuk platform tryout CPNS dengan fokus pada:

-   User experience yang baik
-   Security & best practices
-   Scalable architecture
-   Comprehensive documentation

---

**Selamat menggunakan! Semoga sukses ujian CPNS! 🎉**
