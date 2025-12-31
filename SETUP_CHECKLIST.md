# ✅ SETUP CHECKLIST

Gunakan checklist ini untuk memastikan website Anda sudah setup dengan benar.

---

## 📦 PHASE 1: FILE & FOLDER

Pastikan semua file & folder ada:

- [ ] Folder `/css` ada
- [ ] Folder `/js` ada
- [ ] Folder `/api` ada
- [ ] Folder `/images` ada
- [ ] File `index.php` ada
- [ ] File `config.php` ada
- [ ] File `functions.php` ada
- [ ] File `css/style.css` ada
- [ ] File `js/script.js` ada
- [ ] File `api/add_wish.php` ada
- [ ] File `.htaccess` ada
- [ ] File `images/couple.jpg` ada

**Total file: Minimum 11 file**

---

## ⚙️ PHASE 2: KONFIGURASI

Edit file `config.php`:

- [ ] `GROOM_NAME` sudah diubah sesuai nama
- [ ] `BRIDE_NAME` sudah diubah sesuai nama
- [ ] `WEDDING_DATE` format YYYY-MM-DD (contoh: 2026-06-15)
- [ ] `WEDDING_TIME` format HH:MM (contoh: 14:00)
- [ ] `WEDDING_LOCATION` sudah diubah dengan alamat lengkap

**Contoh format benar:**
```php
define('GROOM_NAME', 'Ahmad Dwiputra');
define('BRIDE_NAME', 'Siti Nurhaliza');
define('WEDDING_DATE', '2026-06-20');
define('WEDDING_TIME', '14:00');
define('WEDDING_LOCATION', 'Gedung Taman Impian Jaya, Jl. Gatot Subroto No. 1, Jakarta Selatan');
```

---

## 📸 PHASE 3: FOTO PRE-WED

- [ ] Foto pre-wed sudah disiapkan
- [ ] Foto sudah di-crop (aspect ratio 1:1 atau landscape)
- [ ] Foto ukurannya cukup besar (minimal 600x600 px)
- [ ] Foto dengan nama `couple.jpg`
- [ ] Foto sudah di-copy ke folder `/images/`
- [ ] File extension: `.jpg` atau `.png` (case sensitive!)

**Ukuran rekomendasi:**
- Minimal: 600x600 pixel
- Optimal: 1200x1200 pixel
- Format: JPG atau PNG
- File size: 100-500 KB (jangan terlalu besar)

---

## 🎁 PHASE 4: INFO HADIAH

Edit `index.php`, bagian `#gifts`:

- [ ] Nomor rekening bank sudah diubah
- [ ] Nama penerima sudah diubah
- [ ] Alamat amplop sudah diubah
- [ ] Link wishlist sudah diupdate (opsional)

**Lokasi di index.php:**
```html
<section id="gifts">
    <div class="gifts-container">
        <!-- UBAH INFO INI -->
        <div class="gift-method">
            <div class="gift-label">💳 Transfer Bank</div>
            <div class="gift-details">
                BCA: 1234567890<br>
                <small>a/n NAMA ANDA</small>
            </div>
        </div>
        <!-- ... -->
    </div>
</section>
```

---

## 💻 PHASE 5: SERVER SETUP

### Windows (XAMPP):
- [ ] XAMPP sudah di-install
- [ ] XAMPP Control Panel dibuka
- [ ] Apache Server: Status "Running" (tombol hijau)
- [ ] MySQL Service: Status "Running" (tombol hijau)
- [ ] Folder project di `C:\xampp\htdocs\`

### Mac (MAMP):
- [ ] MAMP sudah di-install
- [ ] MAMP dibuka
- [ ] Web Server: "Started"
- [ ] MySQL: "Started"
- [ ] Folder project di `/Applications/MAMP/htdocs/`

### Linux (LAMP):
- [ ] Apache sudah di-install
- [ ] PHP sudah di-install
- [ ] MySQL sudah di-install
- [ ] Services sudah running
- [ ] Folder project di `/var/www/html/`

---

## 🗄️ PHASE 6: DATABASE

- [ ] MySQL/MariaDB berjalan
- [ ] Akses phpMyAdmin berhasil: `http://localhost/phpmyadmin`
- [ ] Bisa login (default: root, kosong password)
- [ ] Database `wedding_invitation` otomatis terbuat saat akses website
- [ ] Tabel `wishes` ada di database
- [ ] Tabel `gallery` ada di database

**Cara verifikasi:**
1. Buka http://localhost/phpmyadmin
2. Login
3. Di sidebar, cari database `wedding_invitation`
4. Klik, lihat tabel `wishes` dan `gallery`

---

## 🌐 PHASE 7: AKSES WEBSITE

- [ ] Buka browser (Chrome, Firefox, Safari, Edge)
- [ ] Akses: `http://localhost/wedding-invitation-example/`
- [ ] Halaman muncul dengan benar
- [ ] Foto pre-wed muncul
- [ ] Nama pengantin terlihat benar
- [ ] Countdown timer mulai berhitung
- [ ] Menu di bawah berfungsi

---

## 🎨 PHASE 8: FEATURE TEST

### Countdown Timer:
- [ ] Countdown mulai dari hari yang ditentukan
- [ ] Angka berkurang setiap detik
- [ ] Format benar: DD : HH : MM : SS

### Navigation Menu:
- [ ] Klik "Beranda" → scroll ke atas
- [ ] Klik "Hitung Mundur" → scroll ke countdown
- [ ] Klik "Acara" → scroll ke location
- [ ] Klik "Galeri" → scroll ke gallery
- [ ] Klik "Ucapan" → scroll ke wishes
- [ ] Klik "Hadiah" → scroll ke gifts

### Form Ucapan:
- [ ] Form input "Nama Anda" berfungsi
- [ ] Form input "Doa & Ucapan" berfungsi
- [ ] Tombol "Kirim Ucapan" berfungsi
- [ ] Setelah submit, ucapan muncul di list
- [ ] Ucapan disimpan di database

### Layout Responsif:
- [ ] Desktop: Layout 2-3 kolom untuk gallery
- [ ] Tablet: Layout 2 kolom
- [ ] Mobile: Layout 1 kolom
- [ ] Semua text terbaca dengan baik
- [ ] Menu tidak overlapping dengan content

---

## 📱 PHASE 9: MOBILE TEST

Test di smartphone/tablet:

- [ ] Buka website di mobile browser
- [ ] Foto muncul dengan baik
- [ ] Text readable tanpa zoom
- [ ] Menu di bawah responsive
- [ ] Form bisa diisi di mobile
- [ ] Button bisa di-click
- [ ] Countdown timer berjalan
- [ ] Scroll smooth tanpa lag
- [ ] Tidak ada horizontal scroll yang tidak perlu

**Cara test mobile:**
1. Ketahui IP komputer (ipconfig di CMD)
2. Di mobile, akses: `http://[IP_KOMPUTER]/wedding-invitation-example/`
3. Contoh: `http://192.168.1.5/wedding-invitation-example/`

---

## 🎨 PHASE 10: CUSTOMIZATION (OPTIONAL)

Jika ingin customize warna:

- [ ] Edit `css/style.css`
- [ ] Cari `:root { }` section
- [ ] Ubah 6 warna utama:
  ```css
  --primary-brown: #8B6F47;
  --dark-brown: #5C4D3F;
  --light-brown: #D4A574;
  --cream-white: #F5F1E8;
  --pure-white: #FFFFFF;
  ```
- [ ] Hard refresh (Ctrl+F5)
- [ ] Lihat perubahan warna

---

## 🚀 PHASE 11: SEBELUM SHARE

Sebelum dishare ke tamu undangan:

- [ ] Semua checklist di atas sudah done ✅
- [ ] Website bisa diakses stabil (tidak ada error)
- [ ] Semua feature berfungsi
- [ ] Mobile test OK
- [ ] Foto pre-wed sudah tepat
- [ ] Data pernikahan (tanggal, waktu, lokasi) benar
- [ ] Info hadiah sudah lengkap
- [ ] Database test OK (bisa submit ucapan)

---

## 📊 PHASE 12: DEPLOYMENT (JIKA ONLINE)

Jika akan share dengan tamu (upload ke server online):

**Sebelum upload:**
- [ ] Backup semua file lokal
- [ ] Test terakhir kali di localhost
- [ ] Siapkan FTP/SFTP credentials

**Upload ke server:**
- [ ] Upload via FTP/SFTP (jangan drag drop di hosting panel)
- [ ] Set permission folder `images` ke 755
- [ ] Set permission folder `api` ke 755
- [ ] Update database credentials di `config.php` (jika berbeda)
- [ ] Test akses via domain

**Setelah online:**
- [ ] Akses via domain
- [ ] Test semua feature
- [ ] Share link ke WhatsApp tamu
- [ ] Monitor feedback tamu
- [ ] Monitor database (jangan sampai penuh)

---

## 📝 FINAL CHECKLIST

**Pra-Launch:**
- [ ] ✅ Semua file ada (11+ file)
- [ ] ✅ config.php sudah konfigurasi
- [ ] ✅ Foto pre-wed sudah upload
- [ ] ✅ Info hadiah sudah lengkap
- [ ] ✅ Server berjalan (Apache + MySQL)
- [ ] ✅ Website bisa diakses
- [ ] ✅ Semua feature tested
- [ ] ✅ Mobile test passed
- [ ] ✅ Database working

**Kesiapan Share:**
- [ ] ✅ Website stabil & cepat
- [ ] ✅ Tidak ada error di console
- [ ] ✅ Data pernikahan benar
- [ ] ✅ Foto pre-wed bagus
- [ ] ✅ Link ready untuk dishare

---

## 🎉 LAUNCH!

Jika semua checklist selesai:

1. **Copy Link** website Anda
2. **Share ke WhatsApp** tamu dengan pesan cantik
3. **Buat QR Code** dari URL (gunakan qr-server.com)
4. **Posting di Media Sosial** Instagram/Facebook
5. **Bagikan ke Keluarga** besar

---

## 📞 JIKA ADA PROBLEM

Jika ada yang tidak berfungsi:

1. Lihat file: `TROUBLESHOOTING.md`
2. Lihat file: `PANDUAN_INSTALASI.md`
3. Cek file: `QUICK_START.md`
4. Buka Browser Console: `F12`
5. Cek Error Log: XAMPP/MAMP logs folder

---

**Status:** ⭕ Belum Setup / 🟡 Sedang Setup / 🟢 Setup OK!

Silakan tandai checklist saat Anda menyelesaikan setiap phase.

**Sukses untuk pernikahan impian Anda!** 💕💍✨

---

**Estimasi waktu:** 30 menit - 1 jam setup total
**Kesulitan:** Mudah (tidak perlu coding knowledge)
**Support:** Lihat dokumentasi atau troubleshooting guide
