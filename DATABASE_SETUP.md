# 🗄️ SETUP DATABASE - PANDUAN LENGKAP

## ⚡ METODE CEPAT (Recommended)

### Step 1: Pastikan MySQL/MariaDB Berjalan

**Windows (XAMPP):**
1. Buka XAMPP Control Panel
2. Klik tombol "START" di samping "MySQL"
3. Status harus berubah menjadi "Running" (hijau)

**Mac (MAMP):**
1. Buka MAMP
2. Klik "Start Servers"
3. Status menjadi "Started"

**Linux:**
```bash
sudo systemctl start mysql
```

---

### Step 2: Jalankan Setup Script

1. Buka browser
2. Akses: **`http://localhost/wedding-invitation-example/setup.php`**
3. Klik tombol atau tunggu script berjalan
4. Selesai! ✅

Database akan dibuat otomatis dengan:
- Database: `wedding_invitation`
- Table: `wishes` (untuk ucapan tamu)
- Table: `gallery` (untuk galeri foto)

---

## 🔧 METODE MANUAL (Jika Setup Script Tidak Bekerja)

### Option A: Menggunakan phpMyAdmin

**Step 1: Buka phpMyAdmin**
```
http://localhost/phpmyadmin
```

**Step 2: Login**
- Username: `root`
- Password: (kosong atau password Anda)

**Step 3: Buat Database**
1. Klik "New" di sidebar kiri
2. Masukkan nama: `wedding_invitation`
3. Klik "Create"

**Step 4: Buat Tabel "wishes"**
1. Pilih database `wedding_invitation`
2. Klik tab "SQL"
3. Copy-paste query ini:

```sql
CREATE TABLE wishes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guest_name VARCHAR(100) NOT NULL,
    wish_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

4. Klik "Go"

**Step 5: Buat Tabel "gallery"**
Copy-paste query ini di SQL:

```sql
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    image_filename VARCHAR(255) NOT NULL,
    image_caption VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

4. Klik "Go"

**Done!** ✅

---

### Option B: Menggunakan MySQL Command Line

**Step 1: Buka Command Prompt/Terminal**

**Windows (CMD):**
```cmd
cd C:\xampp\mysql\bin
mysql -u root -p
```

**Mac/Linux:**
```bash
mysql -u root -p
```

(Tekan Enter jika tidak ada password)

**Step 2: Copy-Paste Semua Query Ini:**

```sql
CREATE DATABASE IF NOT EXISTS wedding_invitation;

USE wedding_invitation;

CREATE TABLE IF NOT EXISTS wishes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guest_name VARCHAR(100) NOT NULL,
    wish_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    image_filename VARCHAR(255) NOT NULL,
    image_caption VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SHOW TABLES;
```

**Step 3: Verifikasi**
Jika muncul:
```
+-----------+
| Tables_in_wedding_invitation |
+-----------+
| gallery   |
| wishes    |
+-----------+
```

Berarti berhasil! ✅

---

## ✅ VERIFIKASI DATABASE

Setelah database dibuat, verifikasi dengan:

**Di phpMyAdmin:**
1. Lihat di sidebar kiri
2. Cari `wedding_invitation`
3. Klik, pastikan ada 2 tabel: `wishes` dan `gallery`

**Atau akses website:**
1. Buka: `http://localhost/wedding-invitation-example/`
2. Jika halaman loading normal (tidak error), database OK! ✅

---

## ❌ TROUBLESHOOTING

### Masalah: "Connection refused"

**Solusi:**
1. Pastikan MySQL/MariaDB running
2. Di XAMPP Control Panel, klik START di MySQL
3. Tunggu sampai status "Running"
4. Coba lagi

---

### Masalah: "Access denied for user 'root'"

**Solusi:**
1. Buka `config.php`
2. Ubah password:
```php
define('DB_PASS', 'password-anda-jika-ada');
```

3. Jika lupa password, reset di XAMPP

---

### Masalah: "Database already exists"

**Solusi:**
Tidak masalah! Script akan skip jika database sudah ada. Anda bisa:
1. Gunakan yang sudah ada, atau
2. Hapus di phpMyAdmin dan buat ulang

---

### Masalah: Setup.php tidak ditemukan (404)

**Solusi:**
1. Pastikan file `setup.php` ada di folder project
2. Folder harus: `C:\xampp\htdocs\wedding-invitation-example\`
3. Coba akses: `http://localhost/`
4. Lihat apakah folder muncul

---

## 📋 DATABASE SCHEMA

### Tabel: wishes
```
Kolom           | Type         | Keterangan
----------------|--------------|------------------
id              | INT          | Primary key, auto increment
guest_name      | VARCHAR(100) | Nama tamu (wajib)
wish_text       | TEXT         | Isi ucapan (wajib)
created_at      | TIMESTAMP    | Waktu submit (otomatis)
```

**Contoh data:**
```
id=1, guest_name="Ahmad", wish_text="Selamat!", created_at="2025-12-31 10:00:00"
```

---

### Tabel: gallery
```
Kolom           | Type         | Keterangan
----------------|--------------|------------------
id              | INT          | Primary key, auto increment
image_filename  | VARCHAR(255) | Nama file foto
image_caption   | VARCHAR(255) | Deskripsi foto (optional)
created_at      | TIMESTAMP    | Waktu ditambah (otomatis)
```

---

## 🚀 SETELAH DATABASE JADI

Langkah berikutnya:

1. **Edit config.php**
   - Ganti GROOM_NAME, BRIDE_NAME
   - Ganti WEDDING_DATE, WEDDING_TIME
   - Ganti WEDDING_LOCATION

2. **Upload Couple.jpg**
   - Letakkan foto pre-wed di `/images/couple.jpg`

3. **Akses Website**
   - Buka: `http://localhost/wedding-invitation-example/`

4. **Test Fitur**
   - Cek countdown timer
   - Test form ucapan
   - Lihat apakah data tersimpan

5. **Done!** 🎉

---

## 💾 BACKUP DATABASE

Setelah database berisi data, lakukan backup:

**Di phpMyAdmin:**
1. Pilih database `wedding_invitation`
2. Klik "Export"
3. Download file SQL
4. Simpan di tempat aman

---

**Database Anda sudah siap!** 🎉

Hubungi jika ada masalah. Wassalamu'alaikum! 🤲
