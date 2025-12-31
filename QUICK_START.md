# QUICK START GUIDE

Panduan singkat untuk memulai website undangan pernikahan Anda.

## ⚡ 5 Menit Setup

### 1. Edit `config.php` (2 menit)

Buka file `config.php` dan ubah:

```php
// UBAH BAGIAN INI:
define('GROOM_NAME', 'NAMA PENGANTIN LAKI-LAKI ANDA');
define('BRIDE_NAME', 'NAMA PENGANTIN PEREMPUAN ANDA');
define('WEDDING_DATE', 'YYYY-MM-DD'); // Contoh: 2026-06-15
define('WEDDING_TIME', 'HH:MM');      // Contoh: 14:00
define('WEDDING_LOCATION', 'ALAMAT LENGKAP LOKASI PERNIKAHAN ANDA');
```

### 2. Upload Foto (1 menit)

- Letakkan foto pre-wedding bernama `couple.jpg` di folder `/images/`
- Foto harus landscape, minimal 600x600 pixel

### 3. Update Hadiah (1 menit)

Di `index.php` bagian `#gifts`, ubah:
- Nomor rekening bank
- Alamat amplop
- Link wishlist

### 4. Akses Website (1 menit)

```
http://localhost/wedding-invitation-example/
```

## 📊 Struktur Halaman

Website dibagi menjadi 6 bagian yang bisa di-scroll:

1. **Beranda** - Foto dan nama pengantin
2. **Hitung Mundur** - Countdown otomatis
3. **Acara** - Tanggal, waktu, lokasi
4. **Galeri** - Foto pre-wedding
5. **Ucapan** - Tamu bisa beri doa dan ucapan
6. **Hadiah** - Info cara memberi hadiah
7. **Terima Kasih** - Pesan penutup

## 🎨 Warna Tema

Sudah menggunakan white & brown aesthetic yang bagus. Jika ingin ubah:

Edit `css/style.css` - cari section `:root` dan ubah warna:

```css
--primary-brown: #8B6F47;    /* Warna utama */
--dark-brown: #5C4D3F;       /* Warna gelap */
--light-brown: #D4A574;      /* Warna terang */
```

## 📱 Navigation Menu

Menu di bawah layar sudah tersedia dan berfungsi. Tamu bisa langsung klik untuk:
- Beranda
- Hitung Mundur
- Acara
- Galeri
- Ucapan
- Hadiah

## 💾 Database

Database dan tabel akan dibuat **otomatis** saat pertama kali akses. Tidak perlu setup manual!

**Tabel `wishes`** - Menyimpan ucapan tamu
**Tabel `gallery`** - Menyimpan foto (future use)

## 🔧 Perubahan Umum

### Ubah Subtitle Pembuka
Di `index.php` cari:
```html
<p class="subtitle">Dengan memohon rahmat dan ridho Allah SWT,</p>
```
Ubah sesuai keinginan.

### Ubah Teks Menu
Di `index.php` bagian `<nav>`, ubah text link navigasi.

### Ubah Font
Di `css/style.css`, ubah di bagian `body`:
```css
font-family: 'Font Name', sans-serif;
```

Bisa tambah dari Google Fonts.

## ✨ Fitur Keren

✅ **Countdown Timer** - Hitung mundur real-time  
✅ **Responsive Design** - Mobile friendly  
✅ **Database Integration** - Simpan ucapan tamu  
✅ **Smooth Scrolling** - Navigasi mulus  
✅ **Aesthetic Design** - Tema putih & coklat elegan  

## 🚀 Tips Lanjutan

### Menambah Musik Latar
Buat folder `/music/`, masukkan file MP3, edit `index.php`:
```html
<audio autoplay loop>
    <source src="music/song.mp3" type="audio/mpeg">
</audio>
```

### Menambah Google Fonts
Di `index.php` `<head>`, tambahkan:
```html
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
```

Kemudian di `css/style.css`:
```css
h1 { font-family: 'Playfair Display', serif; }
```

### Gallery dengan Multiple Foto
Rename foto Anda:
- `couple.jpg` - Foto di header
- `pre-wed-1.jpg`, `pre-wed-2.jpg`, dll - Foto gallery

Edit `index.php` gallery section untuk menambah foto.

## ❓ Masalah Umum

**Foto tidak muncul?**
- Pastikan file `couple.jpg` di folder `/images/`
- Cek nama file (case-sensitive di Linux)

**Form ucapan tidak berfungsi?**
- Buka F12 Console di browser
- Pastikan `api/add_wish.php` ada
- Check MySQL connection

**Website tidak bisa diakses?**
- Pastikan Apache/MySQL jalan (XAMPP Control Panel)
- Cek folder path
- Buka `http://localhost/` dulu untuk test

## 📖 File Penting

```
index.php          ← Main file (Edit nama, foto, ucapan)
config.php         ← Database & wedding details (WAJIB edit)
css/style.css      ← Styling & warna (opsional edit)
js/script.js       ← Countdown timer (jangan di-edit)
functions.php      ← Database functions (jangan di-edit)
api/add_wish.php   ← API endpoint (jangan di-edit)
```

## 📤 Share Website

Setelah live di server:

1. **Share link** ke tamu: `https://yourdomain.com/wedding`
2. **Buat QR Code** dari URL
3. **Share di WhatsApp** dengan preview thumbnail

## 🎉 You're Ready!

Website undangan Anda sudah siap. Sekarang:
1. Share ke tamu undangan
2. Kumpulkan ucapan dan doa mereka
3. Nikmati momen spesial Anda! 💕

---

**Butuh bantuan?** Lihat `README.md` atau `PANDUAN_INSTALASI.md`

**Selamat menikah!** 🎊
