# 📁 STRUKTUR PROJECT

```
wedding-invitation-example/
│
├── 📄 index.php                 ← MAIN FILE (Halaman utama)
├── 📄 config.php                ← KONFIGURASI (Edit nama, tanggal, lokasi)
├── 📄 functions.php             ← Database functions (Jangan di-edit)
├── 📄 README.md                 ← Dokumentasi lengkap (English)
├── 📄 PANDUAN_INSTALASI.md      ← Panduan setup (Indonesia)
├── 📄 QUICK_START.md            ← Quick start guide (Indonesia)
├── 📄 CONTOH_DATA.md            ← Contoh data untuk referensi
├── 📄 .htaccess                 ← Apache configuration
│
├── 📁 css/
│   └── 📄 style.css             ← Styling utama (bisa di-customize)
│
├── 📁 js/
│   └── 📄 script.js             ← Countdown & interaksi (Jangan di-edit)
│
├── 📁 api/
│   └── 📄 add_wish.php          ← Endpoint untuk tambah ucapan
│
└── 📁 images/
    └── 📄 couple.jpg            ← GANTI DENGAN FOTO PRE-WED ANDA
```

## 📋 FILE PENTING

### HARUS DIEDIT (WAJIB):
1. **config.php** - Nama, tanggal, waktu, lokasi pernikahan
2. **images/couple.jpg** - Foto pre-wed
3. **index.php** - Info hadiah, ucapan

### BISA DIEDIT (OPSIONAL):
1. **css/style.css** - Warna tema
2. **index.php** - Text subtitle, custom message

### JANGAN DIEDIT:
1. **functions.php** - Database functions
2. **js/script.js** - Countdown timer
3. **api/add_wish.php** - API endpoint

## 🎯 SECTION YANG ADA DI WEBSITE

```
1. HEADER / BERANDA
   ├── Foto Pre-wed (dari images/couple.jpg)
   ├── Nama Pengantin
   └── Subtitle pembuka

2. COUNTDOWN / HITUNG MUNDUR
   ├── Hari (dari config.php WEDDING_DATE)
   ├── Jam
   ├── Menit
   └── Detik

3. LOCATION / ACARA
   ├── Tanggal (dari config.php)
   ├── Waktu (dari config.php)
   └── Lokasi (dari config.php)

4. GALLERY / GALERI
   └── Foto pre-wed

5. WISHES / UCAPAN
   ├── Form input untuk tamu
   ├── Display ucapan yang sudah masuk
   └── Simpan di database

6. GIFTS / HADIAH
   ├── Info transfer bank
   ├── Alamat amplop
   └── Link wishlist

7. FOOTER / TERIMA KASIH
   └── Pesan penutup
```

## 🗄️ DATABASE TABLES

### `wishes` Table
```sql
CREATE TABLE wishes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guest_name VARCHAR(100) NOT NULL,
    wish_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### `gallery` Table
```sql
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    image_filename VARCHAR(255) NOT NULL,
    image_caption VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Database akan dibuat **otomatis** saat pertama akses! ✨

## 📱 RESPONSIVE BREAKPOINTS

| Device      | Width         | Optimized |
|-------------|---------------|-----------|
| Desktop    | 1024px+      | ✅ Yes   |
| Tablet     | 768-1023px   | ✅ Yes   |
| Mobile     | 480-767px    | ✅ Yes   |
| Small Mbl  | <480px       | ✅ Yes   |

## 🎨 WARNA TEMA

```
Primary Brown:    #8B6F47  (Coklat utama)
Dark Brown:       #5C4D3F  (Coklat gelap)
Light Brown:      #D4A574  (Coklat terang)
Cream White:      #F5F1E8  (Background terang)
Pure White:       #FFFFFF  (Putih)
Text Dark:        #3E3E3E  (Teks gelap)
Text Light:       #6D6D6D  (Teks terang)
```

## 🔧 TEKNOLOGI

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Framework**: Tanpa framework (Pure PHP)
- **Design**: Responsive, Mobile-first

## 📊 SIZE GUIDE

| File          | Size    | Type      |
|---------------|---------|-----------|
| style.css     | ~15 KB  | CSS       |
| script.js     | ~3 KB   | JS        |
| config.php    | ~2 KB   | PHP       |
| index.php     | ~8 KB   | PHP       |
| couple.jpg    | 50-200 KB| Image     |

Total tanpa gambar: ~30 KB
Website sangat ringan dan cepat! ⚡

## ✅ CHECKLIST SETUP

- [ ] Copy folder ke htdocs/www
- [ ] Edit config.php
- [ ] Upload couple.jpg ke images/
- [ ] Edit hadiah info di index.php
- [ ] Akses http://localhost/wedding-invitation-example/
- [ ] Test countdown timer
- [ ] Test form ucapan
- [ ] Test di mobile
- [ ] Customize warna (opsional)
- [ ] Share ke tamu! 🎉

## 🚀 DEPLOYMENT STEPS

1. **Local Testing**
   - Setup XAMPP/MAMP
   - Test all features

2. **Online Deployment**
   - Beli hosting PHP + MySQL
   - Upload files via FTP
   - Update config.php
   - Access via domain

3. **Share**
   - Copy URL
   - Share ke WhatsApp
   - Buat QR Code
   - Post di social media

---

**Website siap pakai dalam 5 menit!** ⚡

Butuh bantuan? Lihat dokumentasi di README.md atau PANDUAN_INSTALASI.md
