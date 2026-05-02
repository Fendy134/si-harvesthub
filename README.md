# 🌾 Harvest Hub - Platform Jual-Beli Hasil Panen

Platform marketplace untuk jual-beli hasil panen langsung dari petani lokal. Dibangun dengan PHP native, MySQL, dan desain modern responsive.

![Harvest Hub](assets/img/hero-bg.jpeg)

## 📋 Fitur Utama

### 👨‍💼 Admin
- ✅ Dashboard dengan statistik real-time
- ✅ Kelola Produk (CRUD - Create, Read, Update, Delete)
- ✅ Kelola Pesanan
- ✅ Verifikasi Pembayaran
- ✅ Upload gambar produk

### 👤 User
- ✅ Browse & filter produk
- ✅ Keranjang belanja
- ✅ Checkout dengan multiple metode pembayaran
- ✅ Upload bukti transfer
- ✅ Tracking status pesanan
- ✅ Riwayat pembelian

### 🎨 Tampilan
- ✅ Background gambar sawah yang indah
- ✅ Responsive design (mobile-friendly)
- ✅ Modern UI/UX
- ✅ Smooth animations

## 🛠️ Teknologi

- **Backend:** PHP 8.2+
- **Database:** MySQL 8.0+
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** Apache 2.4+
- **Tools:** Laragon / XAMPP

## 📦 Instalasi

### Prasyarat
- PHP 8.0 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache Web Server
- Laragon / XAMPP / WAMP

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/harvest-hub.git
   cd harvest-hub
   ```

2. **Setup Database**
   - Buat database baru bernama `harvest_hub`
   - Import file `database.sql` ke database tersebut
   
   Via MySQL CLI:
   ```bash
   mysql -u root -p
   CREATE DATABASE harvest_hub;
   USE harvest_hub;
   SOURCE database.sql;
   ```
   
   Atau via phpMyAdmin/HeidiSQL:
   - Buka phpMyAdmin
   - Buat database `harvest_hub`
   - Import file `database.sql`

3. **Konfigurasi Database**
   - Copy file `config/database.php.example` menjadi `config/database.php`
   - Edit sesuai konfigurasi database Anda:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'harvest_hub');
   ```

4. **Setup Folder Upload**
   - Pastikan folder `uploads/` memiliki permission write
   - Windows: Full Control untuk Everyone
   - Linux/Mac: `chmod -R 755 uploads/`

5. **Jalankan Aplikasi**
   
   **Opsi 1: Via Laragon/XAMPP**
   - Copy folder project ke `htdocs` atau `www`
   - Start Apache & MySQL
   - Akses: `http://localhost/harvest-hub`
   
   **Opsi 2: Via PHP Built-in Server**
   ```bash
   php -S localhost:8000
   ```
   - Akses: `http://localhost:8000`

## 🔐 Login Default

### Admin
- **Email:** admin@harvesthub.com
- **Password:** password

### User Demo (Opsional)
Buat akun baru via halaman Register

## 📁 Struktur Folder

```
harvest-hub/
├── assets/
│   ├── css/
│   │   └── style.css          # Styling utama
│   └── img/
│       ├── hero-bg.jpeg       # Background hero
│       └── no-image.png       # Default product image
├── config/
│   ├── database.php           # Konfigurasi database
│   └── database_sqlite.php    # Alternatif SQLite
├── uploads/
│   ├── products/              # Gambar produk
│   └── bukti_transfer/        # Bukti pembayaran
├── index.php                  # Homepage
├── login.php                  # Halaman login
├── register.php               # Halaman register
├── products.php               # Daftar produk
├── cart.php                   # Keranjang belanja
├── checkout.php               # Checkout
├── orders.php                 # Pesanan user
├── dashboard_admin.php        # Dashboard admin
├── admin_products.php         # Kelola produk
├── admin_orders.php           # Kelola pesanan
├── admin_payments.php         # Verifikasi pembayaran
├── database.sql               # Database schema & data
└── README.md                  # Dokumentasi
```

## 🚀 Deployment

### Hosting Shared (cPanel)
1. Upload semua file via FTP/File Manager
2. Import `database.sql` via phpMyAdmin
3. Edit `config/database.php` sesuai kredensial hosting
4. Set permission folder `uploads/` ke 755

### VPS/Cloud (Linux)
1. Clone repository
2. Setup Apache/Nginx virtual host
3. Import database
4. Set permission: `chmod -R 755 uploads/`
5. Restart web server

## 🔒 Keamanan

- ✅ Password di-hash dengan `password_hash()` (bcrypt)
- ✅ Prepared statements untuk mencegah SQL Injection
- ✅ XSS protection dengan `htmlspecialchars()`
- ✅ CSRF protection (bisa ditambahkan)
- ✅ File upload validation
- ✅ `.htaccess` security headers

## 📝 TODO / Roadmap

- [ ] Implementasi CSRF token
- [ ] Email notification untuk pesanan
- [ ] Payment gateway integration (Midtrans, etc)
- [ ] Rating & review produk
- [ ] Wishlist
- [ ] Export laporan (PDF/Excel)
- [ ] Multi-language support
- [ ] PWA (Progressive Web App)

## 🐛 Troubleshooting

### Error: Forbidden
- Cek permission folder
- Cek file `.htaccess`
- Restart Apache

### Gambar tidak muncul
- Cek folder `uploads/` ada dan writable
- Cek path gambar di database

### Database connection failed
- Cek kredensial di `config/database.php`
- Pastikan MySQL running
- Cek nama database sudah benar

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:
1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 Lisensi

Project ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail.

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- Gambar background dari [Unsplash](https://unsplash.com)
- Icons dari emoji native
- Inspirasi dari marketplace lokal Indonesia

---

⭐ Jika project ini membantu, berikan star ya! ⭐
