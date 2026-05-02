# 🔧 Troubleshooting MySQL XAMPP

## Error: MySQL shutdown unexpectedly

### Penyebab Umum:
1. Port 3306 sudah digunakan aplikasi lain
2. File MySQL corrupt
3. Crash sebelumnya
4. Antivirus memblokir

---

## ✅ SOLUSI 1: Ganti Port MySQL (TERCEPAT)

### Langkah:
1. Buka XAMPP Control Panel
2. Klik tombol **"Config"** di sebelah MySQL
3. Pilih **"my.ini"**
4. Cari baris:
   ```
   port=3306
   ```
5. Ganti menjadi:
   ```
   port=3307
   ```
6. Cari juga baris:
   ```
   # port=3306
   ```
   Ganti menjadi:
   ```
   # port=3307
   ```
7. **Save** file
8. **Start MySQL** lagi

### Update Konfigurasi Database:
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost:3307'); // Tambah :3307
```

---

## ✅ SOLUSI 2: Hapus File ibdata1 (Jika Corrupt)

⚠️ **BACKUP DULU!** Ini akan reset database!

### Langkah:
1. Stop MySQL di XAMPP
2. Buka folder: `C:\xampp\mysql\data\`
3. **BACKUP** folder `data` ke tempat lain
4. Hapus file:
   - `ibdata1`
   - `ib_logfile0`
   - `ib_logfile1`
5. Start MySQL lagi
6. Import ulang `database.sql`

---

## ✅ SOLUSI 3: Cek Port yang Bentrok

### Cek aplikasi yang pakai port 3306:
1. Buka **Command Prompt** (Run as Administrator)
2. Ketik:
   ```bash
   netstat -ano | findstr :3306
   ```
3. Lihat PID (angka terakhir)
4. Buka **Task Manager** → Tab **Details**
5. Cari PID tersebut dan **End Task**
6. Start MySQL lagi

### Aplikasi yang sering bentrok:
- MySQL lain yang sudah terinstall
- PostgreSQL
- Oracle Database
- VMware
- Skype (port lama)

---

## ✅ SOLUSI 4: Disable Antivirus Sementara

Beberapa antivirus memblokir MySQL:
1. Disable antivirus sementara
2. Start MySQL
3. Tambahkan XAMPP ke whitelist antivirus
4. Enable antivirus lagi

---

## ✅ SOLUSI 5: Reinstall MySQL Service

### Langkah:
1. Buka XAMPP Control Panel
2. Klik tombol **"Stop"** di MySQL (jika running)
3. Klik tombol **"Uninstall"** di sebelah kanan MySQL
4. Klik tombol **"Install"** lagi
5. Start MySQL

---

## ✅ SOLUSI 6: Cek Error Log

### Lihat log detail:
1. Buka XAMPP Control Panel
2. Klik tombol **"Logs"** di MySQL
3. Pilih **"Error Log"**
4. Cari pesan error terakhir

### Error umum:
- **"Port already in use"** → Gunakan Solusi 1 atau 3
- **"Can't open file: 'mysql.ibd'"** → Gunakan Solusi 2
- **"Access denied"** → Run XAMPP as Administrator

---

## 🚀 Setelah MySQL Jalan:

### 1. Import Database:
```sql
-- Buka phpMyAdmin: http://localhost/phpmyadmin
-- Klik "Import"
-- Pilih file database.sql
-- Klik "Go"
```

### 2. Test Koneksi:
Buat file `test_db.php`:
```php
<?php
$conn = new mysqli('localhost', 'root', '', 'harvest_hub');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
echo "Koneksi berhasil!";
$conn->close();
?>
```

Akses: `http://localhost/harvest-hub/test_db.php`

---

## 📞 Masih Bermasalah?

### Alternatif Database:
Gunakan **SQLite** (tidak perlu MySQL):
1. Edit `config/database.php`
2. Ganti dengan SQLite connection
3. Tidak perlu XAMPP MySQL

### Atau gunakan:
- **WAMP** (alternatif XAMPP)
- **Laragon** (lebih ringan)
- **Docker MySQL** (lebih stabil)

---

## 💡 Tips Pencegahan:

1. ✅ Selalu **Stop MySQL** sebelum shutdown PC
2. ✅ Jangan force close XAMPP
3. ✅ Backup database secara berkala
4. ✅ Gunakan port custom (3307) untuk menghindari bentrok
5. ✅ Run XAMPP as Administrator

---

**Good luck!** 🍀
