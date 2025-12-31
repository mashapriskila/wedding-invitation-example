# 🔧 TROUBLESHOOTING GUIDE

Panduan mengatasi masalah umum pada website undangan pernikahan.

---

## ❌ MASALAH & SOLUSI

### 1️⃣ DATABASE TIDAK TERBUAT / ERROR DATABASE

**Gejala:**
- Error "Connection failed" atau "Database error"
- Ucapan tidak bisa disimpan
- Halaman error saat diakses

**Solusi:**
1. **Cek MySQL/MariaDB berjalan**
   - Windows (XAMPP): Buka XAMPP Control Panel, klik START di MySQL
   - Mac (MAMP): Buka MAMP, klik "Start Servers"
   - Linux: Jalankan `sudo systemctl start mysql`

2. **Cek Kredensial di config.php**
   ```php
   define('DB_HOST', 'localhost');  // Pastikan localhost
   define('DB_USER', 'root');        // Username default
   define('DB_PASS', '');            // Kosong atau password Anda
   define('DB_NAME', 'wedding_invitation');
   ```

3. **Buat Manual (jika masih error)**
   - Buka phpMyAdmin: http://localhost/phpmyadmin
   - Login (username: root, password: kosong)
   - Klik "New" → Buat database baru
   - Nama: `wedding_invitation`
   - Klik "Create"

4. **Test Connection**
   - Buka browser
   - Akses: http://localhost/wedding-invitation-example/
   - Jika berhasil, database otomatis dikonfigurasi

---

### 2️⃣ FOTO TIDAK MUNCUL

**Gejala:**
- Foto pre-wed tidak tampil (gambar broken)
- Placeholder "Galeri Pre-Wedding" muncul

**Solusi:**

1. **Cek File Foto**
   - Pastikan file `couple.jpg` ada di folder `/images/`
   - Lokasi: `wedding-invitation-example/images/couple.jpg`
   - Format: JPG, PNG, atau WebP
   - Size minimal: 600x600 pixel

2. **Cek Nama File**
   - Linux/Mac: Nama file case-sensitive
   - Jangan gunakan spasi dalam nama file
   - Gunakan format: `couple.jpg` atau `couple.png`

3. **Cek Permission**
   - Folder `/images/` harus readable
   - Windows: Biasanya tidak masalah
   - Linux/Mac: Jalankan `chmod 755 images/`

4. **Verify di HTML**
   - Buka index.php
   - Cari: `<img src="images/couple.jpg"`
   - Pastikan nama file sesuai

5. **Clear Browser Cache**
   - Ctrl+Shift+Delete (Chrome/Firefox)
   - Clear all cache
   - Refresh halaman

---

### 3️⃣ FORM UCAPAN TIDAK BERFUNGSI

**Gejala:**
- Form ucapan tidak bisa disubmit
- Tombol "Kirim Ucapan" tidak merespon
- Error saat submit

**Solusi:**

1. **Buka Browser Console**
   - Windows: F12 → Console tab
   - Mac: Cmd+Option+I → Console
   - Lihat error message yang muncul

2. **Cek File API**
   - Pastikan file `api/add_wish.php` ada
   - Lokasi: `wedding-invitation-example/api/add_wish.php`
   - Jika tidak ada, copy dari backup atau re-create

3. **Cek Database Connection**
   - Buka phpMyAdmin
   - Pastikan database `wedding_invitation` ada
   - Cek tabel `wishes` ada di dalam database

4. **Test Manual via URL**
   - Buka browser
   - Akses: http://localhost/phpmyadmin/
   - Cek tabel `wishes` muncul di list
   - Jika belum ada, database belum fully initialized

5. **Enable Error Reporting**
   - Edit config.php, tambahkan di awal:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
   - Cek error message yang muncul

---

### 4️⃣ COUNTDOWN TIMER TIDAK JALAN

**Gejala:**
- Timer menunjukkan 0:0:0:0
- Countdown tidak berkurang
- Angka tidak berubah

**Solusi:**

1. **Cek Format Tanggal**
   - Di config.php: `define('WEDDING_DATE', '2026-06-15');`
   - Format HARUS: YYYY-MM-DD
   - Jangan gunakan format lain!

2. **Cek Tanggal Sudah Lewat?**
   - Jika tanggal sudah lewat, timer akan menampilkan pesan:
   - "Hari ini adalah hari istimewa!"
   - Update tanggal dengan tahun yang akan datang

3. **Cek JavaScript Jalan**
   - Buka Console (F12)
   - Cari error di console
   - Pastikan script.js ter-load dengan baik

4. **Refresh Browser**
   - Ctrl+F5 (hard refresh)
   - Clear cache (Ctrl+Shift+Delete)
   - Buka tab baru

---

### 5️⃣ WEBSITE TIDAK BISA DIAKSES / TIDAK MUNCUL

**Gejala:**
- "Cannot reach localhost"
- "Connection refused"
- Halaman blank atau error 404

**Solusi:**

1. **Cek Server Berjalan**
   - Windows: XAMPP Control Panel → START Apache & MySQL
   - Mac: MAMP Control Panel → Start Servers
   - Linux: `sudo systemctl start apache2 mysql`

2. **Cek Port**
   - Default Apache: port 80
   - Akses: http://localhost/ (tanpa :80)
   - Jika error, cek port di XAMPP settings

3. **Cek File Location**
   - Windows (XAMPP): `C:\xampp\htdocs\wedding-invitation-example\`
   - Mac (MAMP): `/Applications/MAMP/htdocs/wedding-invitation-example/`
   - Linux: `/var/www/html/wedding-invitation-example/`

4. **Cek Apache Error Log**
   - Windows: `C:\xampp\apache\logs\error.log`
   - Mac: `/Applications/MAMP/logs/apache_error.log`
   - Linux: `/var/log/apache2/error.log`

5. **Restart Server**
   - Stop Apache & MySQL
   - Tunggu 5 detik
   - Start kembali

---

### 6️⃣ NAVIGASI MENU TIDAK BERFUNGSI

**Gejala:**
- Klik menu tidak berpindah ke section
- Scroll tidak smooth
- Menu tetap di atas tapi tidak responsive

**Solusi:**

1. **Cek ID Section**
   - Pastikan ID di HTML sesuai dengan href di nav
   - Contoh: `href="#header"` harus ada `id="header"`

2. **Cek JavaScript**
   - Pastikan `script.js` ter-load
   - Buka Console, tidak ada error

3. **Cek CSS**
   - `scroll-behavior: smooth;` di style.css

4. **Update Manual**
   - Edit index.php
   - Pastikan semua section punya unique ID
   - Pastikan nav link sesuai

---

### 7️⃣ TAMPILAN BERANTAKAN / TIDAK RESPONSIVE

**Gejala:**
- Layout tidak rapi di mobile
- Text terlalu besar atau kecil
- Foto overlapping dengan text

**Solusi:**

1. **Cek Viewport Meta Tag**
   - Di index.php `<head>`:
   ```html
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   ```

2. **Clear CSS Cache**
   - Ctrl+Shift+Delete (Chrome)
   - Clear CSS/Style cache
   - Refresh F5

3. **Test di Responsive Mode**
   - F12 → Toggle device toolbar
   - Pilih mobile device
   - Cek layout

4. **Cek CSS File**
   - Pastikan `css/style.css` ter-load
   - Buka browser console
   - Cek Network tab, ada error 404?

5. **Update Viewport**
   - Edit index.php
   - Pastikan meta viewport ada:
   ```html
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   ```

---

### 8️⃣ WARNA TIDAK SESUAI

**Gejala:**
- Warna tidak white & brown seperti yang diharapkan
- Warna terlalu terang atau terlalu gelap
- Custom color tidak berubah

**Solusi:**

1. **Clear Cache Browser**
   - Ctrl+Shift+Delete
   - Clear all data
   - Restart browser

2. **Edit Warna di CSS**
   - Buka `css/style.css`
   - Cari `:root { }` section
   - Ubah value warna:
   ```css
   --primary-brown: #8B6F47;
   --dark-brown: #5C4D3F;
   ```

3. **Test Warna Baru**
   - Gunakan colorpicker: https://htmlcolorcodes.com/
   - Pilih warna dalam format HEX (#XXXXXX)
   - Ganti di style.css

4. **Buat Custom Theme**
   - Simpan color palette Anda
   - Update semua 6 warna di `:root`
   - Test di browser

---

### 9️⃣ UCAPAN TIDAK TERSIMPAN

**Gejala:**
- Form tersubmit tapi ucapan tidak muncul
- Reload halaman, ucapan hilang
- Database error saat submit

**Solusi:**

1. **Cek Network Response**
   - F12 → Network tab
   - Submit form
   - Cek response dari `add_wish.php`
   - Ada error? Lihat response body

2. **Cek Database Permission**
   - phpMyAdmin → Tabel `wishes`
   - Insert test manually:
   ```sql
   INSERT INTO wishes (guest_name, wish_text) 
   VALUES ('Test', 'Ini test ucapan');
   ```
   - Berhasil? Database OK
   - Gagal? Permission issue

3. **Cek POST Data**
   - Edit `api/add_wish.php`
   - Tambahkan di awal:
   ```php
   error_log(print_r($_POST, true));
   ```
   - Submit form
   - Check error log apakah POST data ada

4. **Test dengan Tool**
   - Gunakan Postman atau cURL
   - Test `api/add_wish.php`
   - Verifikasi response

---

### 🔟 UPLOAD FOTO TIDAK BERFUNGSI

**Gejala:**
- Foto tidak bisa diupload ke gallery
- Gallery tetap kosong

**Solusi:**

1. **Manual Upload**
   - Letakkan foto di folder `/images/`
   - Edit `index.php` gallery section
   - Tambahkan manual:
   ```html
   <div class="gallery-item">
       <img src="images/foto-anda.jpg" alt="Keterangan">
   </div>
   ```

2. **Cek Permission Folder**
   - Linux/Mac: `chmod 755 images/`
   - Folder harus writable

3. **Cek File Size**
   - Jangan lebih dari 5 MB
   - Compress dulu jika perlu

4. **Browser Support**
   - Gunakan Chrome, Firefox, Safari terbaru
   - Internet Explorer tidak didukung

---

## 🔍 DEBUG CHECKLIST

Saat terjadi masalah, lakukan hal ini secara urut:

- [ ] Buka Browser Console (F12)
- [ ] Cek apakah ada error message
- [ ] Restart Apache/MySQL
- [ ] Clear browser cache (Ctrl+Shift+Delete)
- [ ] Hard refresh (Ctrl+F5)
- [ ] Buka phpMyAdmin, cek database
- [ ] Cek file permissions (di Linux/Mac)
- [ ] Baca error log Apache/PHP
- [ ] Test di browser lain
- [ ] Test di incognito/private mode

---

## 📞 BANTUAN LANJUTAN

Jika masalah tidak teratasi:

1. **Cek Error Log**
   - XAMPP: `C:\xampp\apache\logs\error.log`
   - MAMP: `/Applications/MAMP/logs/apache_error.log`
   - Linux: `/var/log/apache2/error.log`

2. **Check phpMyAdmin**
   - http://localhost/phpmyadmin
   - Verify database & tables exist
   - Check data yang sudah disimpan

3. **Test Simple Script**
   ```php
   <?php
   echo "PHP works!";
   echo date('Y-m-d H:i:s');
   phpinfo();
   ?>
   ```

4. **Use Developer Tools**
   - F12 → Elements, Console, Network tabs
   - Monitor real-time response
   - Identify exact error source

---

## ⚠️ COMMON MISTAKES

❌ **Jangan:**
- Hapus file `.htaccess`
- Edit `functions.php` atau `script.js`
- Ubah nama database di config.php tanpa buat database baru
- Gunakan spasi dalam nama file
- Simpan file dengan encoding ANSI (gunakan UTF-8)

✅ **Lakukan:**
- Backup config.php sebelum ubah
- Test di localhost dulu
- Backup database secara berkala
- Gunakan strong password jika deploy online
- Keep PHP & MySQL updated

---

**Semoga masalahnya teratasi! Good luck!** 🍀

Jika masih bermasalah, silakan review dokumentasi lain:
- README.md
- PANDUAN_INSTALASI.md
- QUICK_START.md
