# 🚀 QUICK START GUIDE

## ⚡ Mulai Cepat

### 1. First Time Setup (5 menit)

```bash
# Navigate ke project
cd e:\laragon\www\tryout

# Install dependencies
composer install && npm install

# Generate key & setup database
php artisan key:generate
php artisan migrate:fresh --seed

# Compile assets
npm run dev
```

### 2. Jalankan Server

Terminal 1 - Laravel Server:

```bash
php artisan serve
```

Akses di: http://localhost:8000

Terminal 2 - Vite Dev Server:

```bash
npm run dev
```

## 👤 Test Accounts

### Admin Login

```
Email: admin@tryout.test
Password: password
URL: http://localhost:8000/admin
```

### Regular User

```
Email: Gunakan salah satu dari user yang di-seed
Password: password
URL: http://localhost:8000
```

## 🎯 Testing Workflow

### 1. Test User Registration

1. Go to `/register`
2. Fill form dengan data Anda
3. Submit & auto-login
4. Redirect ke homepage

### 2. Test Buying Package

1. Login sebagai user
2. Klik "Tambah Ke Keranjang" di paket apapun
3. Go to `/cart`
4. Click "Lanjutkan Pembayaran"
5. Pilih payment method
6. Click "Selesai" → Otomatis pembayaran sukses (demo mode)
7. Redirect ke `/my-packages` dengan paket sudah aktif

### 3. Test Tryout Exam

1. Di `/my-packages`, klik "Mulai Tryout"
2. Soal akan dimulai dengan timer
3. Pilih jawaban (akan auto-save)
4. Gunakan navigation buttons atau arrow keys
5. Saat waktu habis atau click "Selesai & Submit" → Exam finished
6. View results di `/tryout/{id}/results`
7. Click "Lihat Pembahasan" untuk detail setiap soal

### 4. Test Admin Panel

1. Login sebagai admin
2. Akses `/admin`
3. Explore menu:
    - Dashboard → Lihat statistik
    - Kelola Kategori → CRUD kategori
    - Kelola Paket → CRUD paket
    - Kelola Soal → Lihat list soal
    - Kelola User → Lihat & edit user
    - Kelola Pembayaran → Verifikasi payment

## 📝 Catatan Penting

### Database

-   Seeding menambahkan:
    -   1 admin user
    -   10 regular users
    -   2 categories (SKD, SKB)
    -   3 packages
    -   180 questions + answers (100 SKD + 80 SKB)

### Payment System

-   Dalam development, pembayaran langsung completed
-   Untuk production, integrate dengan Midtrans/iPaymu/Payment gateway lain

### Styling

-   Custom CSS di `resources/css/app.css`
-   Tailwind CSS utility classes
-   Responsive design (mobile-first)

## 🛠️ Development Tips

### Useful Commands

```bash
# Create admin user manually
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin2', 'email' => 'admin2@test.com', 'password' => bcrypt('password'), 'role' => 'admin'])

# Check routes
php artisan route:list

# Migrate fresh & seed
php artisan migrate:fresh --seed

# Clear cache
php artisan config:clear
php artisan cache:clear

# Check log errors
tail -f storage/logs/laravel.log
```

### Database Management

```bash
# See current DB connection
php artisan tinker
>>> DB::connection()->getName()

# Check table structure
>>> DB::select("PRAGMA table_info(users)")
```

### Testing API

```bash
# Test route tanpa UI
php artisan tinker
>>> Route::getRoutes()->match(Request::create('/', 'GET'));
```

## 🐛 Troubleshooting

### Problem: Migrations fail

```bash
# Solution: Fresh database
php artisan migrate:fresh --seed
```

### Problem: Assets not loading (CSS/JS)

```bash
# Solution: Recompile
npm run dev
# or
npm run build
```

### Problem: 404 pada routes

```bash
# Solution: Check routes
php artisan route:list
php artisan route:clear
php artisan cache:clear
```

### Problem: Database locked

```bash
# Solution: Restart server dan delete database
php artisan migrate:fresh --seed
```

### Problem: Can't login

```bash
# Check user exists
php artisan tinker
>>> User::where('email', 'admin@tryout.test')->first()
```

## 📊 Database Browser

Untuk browse database:

### Option 1: Laravel Tinker

```bash
php artisan tinker
>>> User::all()
>>> Package::with('questions')->get()
>>> Tryout::with('userAnswers')->first()
```

### Option 2: SQLite Browser

-   Download SQLite Browser
-   Open `database/database.sqlite`
-   Browse tables langsung

## 🎨 Customization

### Change Colors

Edit `resources/css/app.css` utility classes

### Modify Package Price

Edit DatabaseSeeder atau langsung via admin panel

### Add More Questions

1. Go to `/admin/questions`
2. Click "+ Tambah Soal"
3. Fill form
4. Add answers untuk soal tersebut

## 📚 Learning Resources

### Laravel 12

-   Docs: https://laravel.com/docs/12.x
-   Eloquent: https://laravel.com/docs/12.x/eloquent

### Tailwind CSS

-   Official: https://tailwindcss.com
-   Components: https://tailwindui.com

### PHP

-   Official: https://www.php.net/manual

## ✅ Checklist Setup

-   [ ] Composer packages installed
-   [ ] NPM packages installed
-   [ ] .env file created
-   [ ] APP_KEY generated
-   [ ] Database migrations ran
-   [ ] Seeders executed
-   [ ] Assets compiled (npm run dev)
-   [ ] Server running (php artisan serve)
-   [ ] Can access http://localhost:8000
-   [ ] Can login as admin
-   [ ] Can login as user
-   [ ] Can view packages
-   [ ] Can test tryout flow

## 🎉 Next Steps

Setelah setup sukses:

1. **Test all features** menggunakan workflow di atas
2. **Integrate payment gateway** jika untuk production
3. **Deploy** ke hosting (Heroku, AWS, HostGator, dll)
4. **Monitor** user activity & analytics
5. **Update questions** secara berkala

---

**Happy Coding! 🚀**
