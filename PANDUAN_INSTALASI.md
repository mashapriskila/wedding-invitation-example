# PANDUAN INSTALASI WEBSITE UNDANGAN PERNIKAHAN

## 📋 Persyaratan Sistem

1. **Server Web**: Apache/Nginx dengan support PHP
2. **PHP**: Versi 7.4 atau lebih tinggi
3. **Database**: MySQL 5.7+ atau MariaDB 10.3+
4. **Browser**: Chrome, Firefox, Safari, Edge (versi terbaru)

## 🛠️ Langkah-Langkah Instalasi

### Langkah 1: Setup Server Lokal

**Untuk Windows (XAMPP):**
1. Download XAMPP dari https://www.apachefriends.org/
2. Install XAMPP
3. Jalankan XAMPP Control Panel
4. Pastikan Apache dan MySQL berjalan (tombol Start)

**Untuk Mac (MAMP):**
1. Download MAMP dari https://www.mamp.info/
2. Install dan jalankan MAMP
3. Pastikan Apache dan MySQL berjalan

**Untuk Linux (LAMP):**
```bash
sudo apt-get update
sudo apt-get install apache2 php mysql-server
sudo systemctl start apache2
sudo systemctl start mysql
```

### Langkah 2: Copy Project

1. Copy folder `wedding-invitation-example` ke:
   - **Windows (XAMPP)**: `C:\xampp\htdocs\`
   - **Mac (MAMP)**: `/Applications/MAMP/htdocs/`
   - **Linux**: `/var/www/html/`

### Langkah 3: Konfigurasi Database

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Login dengan:
   - Username: `root`
   - Password: (kosong untuk default)
3. Database akan dibuat otomatis saat pertama kali mengakses website

### Langkah 4: Edit Konfigurasi

Buka file `config.php` dengan text editor dan ubah data berikut:

```php
// Ubah nama pengantin
define('GROOM_NAME', 'Nama Pengantin Laki-laki');
define('BRIDE_NAME', 'Nama Pengantin Perempuan');

// Ubah tanggal pernikahan (format: YYYY-MM-DD)
define('WEDDING_DATE', '2026-06-15');

// Ubah jam pernikahan (format: HH:MM)
define('WEDDING_TIME', '14:00');

// Ubah lokasi pernikahan
define('WEDDING_LOCATION', 'Gedung Pernikahan ABC, Jalan Contoh No. 123, Kota, Indonesia');
```

### Langkah 5: Upload Foto Pre-Wedding

1. Siapkan foto pre-wedding dalam format JPG atau PNG
2. Ukuran ideal: minimal 600x600 px, lebih baik 1200x1200 px
3. Copy foto dengan nama `couple.jpg` ke folder `/images/`
4. Atau rename foto Anda sesuai dengan nama di `index.php`

### Langkah 6: Test Website

1. Buka browser dan akses: `http://localhost/wedding-invitation-example/`
2. Jika berhasil, Anda akan melihat halaman dengan foto, countdown, dan fitur lainnya

## 🎨 Customization

### Mengubah Informasi Hadiah

Edit file `index.php`, cari bagian `#gifts` dan ubah:

```html
<div class="gift-method">
    <div class="gift-label">💳 Transfer Bank</div>
    <div class="gift-details">
        BCA: 1234567890<br>
        <small>a/n Nama Penerima</small>
    </div>
</div>
```

### Mengubah Warna Tema

Edit file `css/style.css` di bagian `:root`:

```css
:root {
    --primary-brown: #8B6F47;      /* Warna coklat utama */
    --dark-brown: #5C4D3F;         /* Coklat gelap */
    --light-brown: #D4A574;        /* Coklat terang */
    --cream-white: #F5F1E8;        /* Background terang */
    --pure-white: #FFFFFF;         /* Putih */
}
```

Untuk tema lain, coba color palettes:
- **Gold Elegant**: `#D4AF37`, `#AA8C2C`, `#F4EFD0`
- **Rose Gold**: `#B76E79`, `#8D5E6E`, `#F4DCDA`
- **Emerald**: `#2D5344`, `#174537`, `#E8F3EF`

### Menambah Musik Latar (Opsional)

Di `index.php`, tambahkan di dalam `<header>`:

```html
<audio id="bgMusic" autoplay loop>
    <source src="music/wedding-song.mp3" type="audio/mpeg">
</audio>
```

Letakkan file musik di folder `/music/`

## 📱 Testing di Mobile

1. Buka browser di phone Anda
2. Akses: `http://[IP_KOMPUTER]:80/wedding-invitation-example/`
3. Ganti `[IP_KOMPUTER]` dengan IP address komputer Anda

Untuk tahu IP komputer:
- **Windows**: Buka CMD, ketik `ipconfig`
- **Mac/Linux**: Buka Terminal, ketik `ifconfig`

Cari IPv4 Address (format: 192.168.x.x)

## 🚀 Deploy ke Server Online

### Menggunakan Hosting PHP Umum

1. Pilih hosting PHP dengan MySQL support
2. Upload semua file menggunakan FTP/SFTP
3. Import database jika diperlukan
4. Update `config.php` dengan kredensial hosting
5. Akses melalui domain Anda

### Menggunakan Netlify + Heroku (Gratis)

Untuk pengalaman terbaik, gunakan platform berbayar seperti:
- **Hostinger** - PHP + MySQL termurah
- **Domainesia** - Hosting lokal Indonesia
- **Bluehost** - Reliable dan mudah setup

## ❓ FAQ

### Q: Foto tidak tampil
**A:** 
- Pastikan file ada di folder `/images/`
- Nama file harus sesuai (case-sensitive di Linux)
- Cek permission folder (755)

### Q: Form ucapan tidak berfungsi
**A:**
- Buka console browser (F12) untuk error message
- Pastikan file `api/add_wish.php` ada
- Check database connection di `config.php`

### Q: Database tidak terbuat
**A:**
- Pastikan MySQL/MariaDB berjalan
- Buka phpMyAdmin dan test connection
- Ubah password root jika sudah diubah di sistem

### Q: Website lambat
**A:**
- Optimalkan ukuran foto (kompres dengan TinyPNG)
- Gunakan CDN untuk images
- Enable PHP caching
- Optimize database queries

## 📞 Support & Troubleshooting

Jika mengalami masalah:

1. **Cek Console Browser**: F12 → Console untuk error message
2. **Check PHP Error Log**: Di folder XAMPP/php/logs
3. **Test Connection**: Buka phpMyAdmin
4. **Verify Permissions**: Folder harus readable/writable

## ✅ Checklist Sebelum Launch

- [ ] Nama pengantin sudah benar
- [ ] Tanggal dan waktu pernikahan sudah benar
- [ ] Lokasi pernikahan sudah benar
- [ ] Foto pre-wedding sudah upload
- [ ] Informasi hadiah sudah update
- [ ] Warna tema sudah customize (opsional)
- [ ] Semua link berfungsi
- [ ] Testing di mobile device
- [ ] Database backup (jika sudah ada data)

## 🎉 Selesai!

Website Anda sudah siap digunakan. Bagikan link dengan tamu undangan dan nikmati ucapan mereka! 

**Sukses untuk pernikahan impian Anda!** 💕

---

**Catatan**: Jangan lupa backup database secara berkala dan keep update PHP version untuk security.
