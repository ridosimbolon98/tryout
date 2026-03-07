# 💳 PANDUAN INTEGRASI MIDTRANS

## 📋 Overview

Aplikasi Tryout CPNS ini sudah terintegrasi dengan **Midtrans** sebagai payment gateway. Midtrans adalah provider pembayaran terpercaya di Indonesia yang mendukung berbagai metode pembayaran:

-   ✅ Transfer Bank (Virtual Account)
-   ✅ Kartu Kredit
-   ✅ E-Wallet (GoPay, OVO, Dana, LinkAja)
-   ✅ BNPL (Cicilan)

---

## 🚀 Langkah Setup Midtrans

### 1. Buat Akun Midtrans

1. Kunjungi [https://midtrans.com/](https://midtrans.com/)
2. Klik **Sign Up** dan pilih **Merchant Dashboard**
3. Isi form dengan data bisnis Anda
4. Verifikasi email
5. Login ke dashboard

### 2. Dapatkan API Keys

1. Login ke [Midtrans Dashboard](https://dashboard.midtrans.com/)
2. Navigasi ke **Settings → Account Settings**
3. Scroll ke section **Credentails**
4. Salin **Server Key** dan **Client Key** (mode Sandbox dulu untuk testing)

### 3. Update File `.env`

Buka file `.env` di root project dan isi dengan credentials Anda:

```env
MIDTRANS_SERVER_KEY=your-midtrans-server-key-here
MIDTRANS_CLIENT_KEY=your-midtrans-client-key-here
MIDTRANS_MERCHANT_ID=your-merchant-id-here
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
```

**Contoh:**

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-T2X5mJ3W9W4aB8mC9R6xZ9W3
MIDTRANS_CLIENT_KEY=SB-Mid-client-K3W4mL2Y9W4aB8mD9S6xZ9W3
MIDTRANS_MERCHANT_ID=G123456789
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
```

> ⚠️ **Penting**: `MIDTRANS_IS_PRODUCTION=false` untuk mode Sandbox (testing). Ubah ke `true` untuk production!

### 4. Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
```

---

## 🧪 Testing Midtrans

### Test Data Sandbox

Midtrans menyediakan test credentials untuk sandbox mode:

#### Kartu Kredit (Visa)

-   Nomor: `4811111111111114`
-   Bulan: `12`
-   Tahun: `25`
-   CVV: `123`

#### Kartu Kredit Master (Success)

-   Nomor: `5105105105105100`
-   Bulan: `12`
-   Tahun: `25`
-   CVV: `123`

#### Virtual Account (Transfer Bank)

-   Gunakan nomor VA yang digenerate oleh Midtrans
-   Transfer dari bank lokal Anda

#### E-Wallet (GoPay)

-   Skip OTP verification
-   Scan QR code (atau skip untuk testing)

### Testing Flow

1. **Register akun user baru** di aplikasi
2. **Login** ke akun
3. **Browse packages** → Pilih paket
4. **Add to cart** → Lihat keranjang
5. **Checkout** → Pilih metode pembayaran
6. **Redirect ke Midtrans Snap** → Pilih metode pembayaran
7. **Masukkan test card data** → Complete payment
8. **Redirect kembali ke aplikasi** → Lihat status pembayaran

---

## 🔧 Konfigurasi File

### File-file yang sudah dibuat/dimodifikasi:

1. **`.env`** - Konfigurasi Midtrans
2. **`config/midtrans.php`** - Config file untuk Midtrans
3. **`app/Http/Controllers/User/CartController.php`** - Payment logic
4. **`routes/web.php`** - Payment routes & webhook
5. **`resources/views/user/payment/finish.blade.php`** - Success page
6. **`resources/views/user/payment/error.blade.php`** - Error page
7. **`resources/views/user/payment/unfinish.blade.php`** - Pending page

---

## 📱 Alur Pembayaran

```
User Browser                Aplikasi                Midtrans
    │                          │                        │
    ├─ Click Checkout ────────→│                        │
    │                          │                        │
    │                          ├─ Create Payment ──────→│
    │                          │  Record                │
    │                          │                        │
    │                          ├─ Get Snap Token ──────→│
    │                          │←────────────────────────┤
    │                          │  Snap Token            │
    │                          │                        │
    │←─ Redirect to Midtrans ──┤                        │
    │                          │                        │
    ├──────────────────────────────────────────────→│
    │  (Select Payment Method  │                    │
    │   & Enter Credentials)   │                    │
    │                          │                    │
    │←────────────────────────────────────────────→│
    │  (Auto Redirect to Finish Page)              │
    │                          │                    │
    │  (Midtrans sends                             │
    │   callback/webhook)      │←─────────────────→│
    │                          │   Confirm Payment  │
    │                          │                    │
    │                          ├─ Update Payment ───→│
    │                          │  Status             │
    │                          │                    │
    └─ Auto-refresh ──────────→│ Check Status
```

---

## 🪝 Webhook Configuration

Midtrans akan mengirimkan notifikasi ke URL webhook Anda ketika ada perubahan status pembayaran.

**Webhook URL:**

```
https://yourdomain.com/webhook/midtrans
```

### Setup di Midtrans Dashboard

1. Login ke Midtrans Dashboard
2. Navigasi ke **Settings → Configuration**
3. Scroll ke **HTTP Notification URL**
4. Masukkan URL webhook Anda
5. Klik **Update**

**Contoh untuk development:**

```
http://localhost:8000/webhook/midtrans
```

> 💡 **Tip**: Untuk testing di localhost, gunakan tool seperti ngrok untuk expose local server ke internet, kemudian gunakan URL ngrok di webhook settings.

---

## 💰 Mengelola Pembayaran

### Di Admin Panel

1. Navigasi ke **Admin → Kelola Pembayaran**
2. Lihat daftar semua pembayaran
3. Klik **Detail** untuk melihat invoice lengkap
4. Status pembayaran akan otomatis ter-update dari Midtrans callback

### Status Pembayaran

| Status        | Arti                   | Aksi                            |
| ------------- | ---------------------- | ------------------------------- |
| **pending**   | Menunggu pembayaran    | Tunggu konfirmasi dari Midtrans |
| **completed** | Pembayaran berhasil    | Paket teraktivasi otomatis      |
| **failed**    | Pembayaran gagal       | User bisa coba lagi             |
| **expired**   | Waktu pembayaran habis | Perlu checkout ulang            |

---

## 🚨 Troubleshooting

### 1. Error "Invalid Credentials"

**Penyebab**: Server Key atau Client Key salah atau belum diisi

**Solusi**:

```bash
# Pastikan .env terisi dengan benar
cat .env | grep MIDTRANS

# Clear cache
php artisan config:clear
php artisan cache:clear
```

### 2. "Snap Token tidak tergenerate"

**Penyebab**: Server Key tidak valid atau format data transaksi salah

**Solusi**:

-   Cek kembali credentials di `.env`
-   Pastikan total_amount > 0
-   Lihat error log di `storage/logs/laravel.log`

```bash
tail -f storage/logs/laravel.log
```

### 3. Webhook tidak diterima

**Penyebab**:

-   Webhook URL belum dikonfigurasi di Midtrans Dashboard
-   URL tidak accessible dari internet
-   Firewall blocking request

**Solusi**:

-   Setup ngrok untuk localhost: `ngrok http 8000`
-   Update webhook URL di Midtrans Dashboard
-   Pastikan route `/webhook/midtrans` tidak protected oleh auth

### 4. Payment berhasil tapi status tidak update

**Penyebab**: Signature verification gagal di webhook handler

**Solusi**:

-   Pastikan Server Key di `.env` benar
-   Cek log: `storage/logs/laravel.log`
-   Verify ulang signature calculation di CartController

---

## 🔐 Security Notes

### DO's ✅

-   ✅ Selalu gunakan HTTPS di production
-   ✅ Simpan Server Key dengan aman (jangan commit ke git)
-   ✅ Verify signature di webhook handler
-   ✅ Gunakan environment variables untuk credentials
-   ✅ Implement CSRF protection (sudah default di Laravel)

### DON'Ts ❌

-   ❌ Jangan share Server Key
-   ❌ Jangan commit `.env` ke repository
-   ❌ Jangan trust client-side validation untuk payment
-   ❌ Jangan skip signature verification di webhook

---

## 📊 Monitoring Payments

### Cek Status Transaksi

1. Login ke Midtrans Dashboard
2. Navigasi ke **Transactions**
3. Search berdasarkan Order ID atau Invoice Number
4. Lihat detail transaksi dan status terbaru

### Export Report

1. Navigasi ke **Reports**
2. Pilih date range
3. Download sebagai CSV/Excel

---

## 🔄 Migrasi ke Production

Ketika siap go live:

### 1. Update Credentials

```env
# Ganti dengan Production Keys dari Midtrans Dashboard
MIDTRANS_SERVER_KEY=your-production-server-key
MIDTRANS_CLIENT_KEY=your-production-client-key
MIDTRANS_IS_PRODUCTION=true
```

### 2. Update Webhook URL

```env
MIDTRANS_WEBHOOK_URL=https://yourdomain.com/webhook/midtrans
```

### 3. Test dengan Real Transaction (Small Amount)

-   Coba pembayaran dengan jumlah kecil (Rp 1.000)
-   Verifikasi di admin panel
-   Check Midtrans Dashboard

### 4. Update Domain

```bash
php artisan config:clear
php artisan cache:clear
```

---

## 📞 Support & Resources

### Midtrans Resources

-   [Dokumentasi Midtrans](https://docs.midtrans.com/)
-   [Midtrans PHP SDK](https://github.com/verifone/midtrans-php)
-   [Midtrans Support](https://support.midtrans.com/)

### Contact

Jika ada pertanyaan atau issue dengan Midtrans integration:

-   Chat dengan support atau lihat dokumentasi resmi Midtrans
-   Check error logs di `storage/logs/laravel.log`
-   Test dengan payment tester tool dari Midtrans

---

## ✅ Checklist Setup

-   [ ] Buat akun Midtrans
-   [ ] Dapatkan Server Key dan Client Key
-   [ ] Update `.env` dengan credentials
-   [ ] Run `php artisan config:clear`
-   [ ] Test dengan Sandbox credentials
-   [ ] Test payment flow end-to-end
-   [ ] Verifikasi webhook menerima callback
-   [ ] Admin panel menunjukkan status pembayaran benar
-   [ ] Paket teraktivasi otomatis setelah pembayaran
-   [ ] Siap untuk production!

---

**Selamat! Aplikasi Anda sudah siap menerima pembayaran dengan Midtrans! 🎉**
