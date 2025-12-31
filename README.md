# Wedding Invitation Website

Sebuah website undangan pernikahan yang indah dengan tema putih dan coklat yang aesthetic. Website ini adalah one-page scrolling dengan berbagai fitur menarik.

## 🎨 Fitur

- ✨ **One-Page Scrolling Design** - Desain modern yang responsif dan mudah diakses
- 📸 **Pre-Wedding Photo Gallery** - Galeri foto pre-wed dengan efek hover yang cantik
- ⏰ **Countdown Timer** - Hitung mundur otomatis ke hari pernikahan
- 💌 **Wishes & Greetings** - Tamu dapat mengirimkan doa dan ucapan langsung ke database
- 🎁 **Gift Information** - Menampilkan informasi pemberian hadiah dan amplop
- 🗺️ **Location & Details** - Informasi lengkap tanggal, waktu, dan lokasi pernikahan
- 📱 **Responsive Design** - Optimal di semua perangkat (desktop, tablet, mobile)
- 🎵 **Smooth Navigation** - Menu navigasi tetap di bawah untuk kemudahan akses
- 🎨 **Aesthetic Color Scheme** - Kombinasi warna putih dan coklat yang elegan

## 📋 Struktur File

```
wedding-invitation-example/
├── index.php              # Halaman utama
├── config.php             # Konfigurasi database dan data pernikahan
├── functions.php          # Fungsi-fungsi utama (CRUD database)
├── css/
│   └── style.css         # Styling utama
├── js/
│   └── script.js         # JavaScript untuk countdown dan interaksi
├── api/
│   └── add_wish.php      # Endpoint untuk menambah ucapan
├── images/               # Folder untuk menyimpan foto
│   └── couple.jpg        # Foto pre-wed (ganti dengan foto Anda)
└── README.md             # File ini
```

## ⚙️ Instalasi & Setup

### 1. Persiapan Server PHP
Pastikan Anda memiliki server PHP lokal (XAMPP, WAMP, LAMP, dll) yang sudah diinstall.

### 2. Setup Database
Database akan dibuat otomatis saat pertama kali mengakses website. Pastikan MySQL/MariaDB berjalan.

### 3. Konfigurasi Database
Edit file `config.php` untuk mengatur kredensial database Anda:

```php
define('DB_HOST', 'localhost');      // Host database
define('DB_USER', 'root');            // Username database
define('DB_PASS', '');                // Password database
define('DB_NAME', 'wedding_invitation'); // Nama database
```

### 4. Konfigurasi Detail Pernikahan
Masih di file `config.php`, ubah data pernikahan Anda:

```php
define('GROOM_NAME', 'Nama Pengantin Laki-laki');
define('BRIDE_NAME', 'Nama Pengantin Perempuan');
define('WEDDING_DATE', '2026-06-15');  // Format: YYYY-MM-DD
define('WEDDING_TIME', '14:00');       // Format: HH:MM
define('WEDDING_LOCATION', 'Alamat lengkap lokasi pernikahan');
```

### 5. Setup Foto Pre-Wedding
1. Ganti file `images/couple.jpg` dengan foto pre-wedding Anda
2. Pastikan resolusi foto cukup besar (minimal 600x600px)
3. Format bisa JPG, PNG, atau WebP

### 6. Menjalankan Website
1. Copy folder `wedding-invitation-example` ke htdocs (XAMPP) atau www (WAMP)
2. Buka browser dan akses: `http://localhost/wedding-invitation-example/`
3. Database akan dibuat otomatis

## 📝 Cara Menggunakan

### Menambah Foto ke Galeri
1. Letakkan foto pre-wedding di folder `/images/`
2. Edit `index.php` atau gunakan admin panel (opsional) untuk menambah foto ke database

### Mengubah Informasi Hadiah
Di section `#gifts` dalam `index.php`, ubah:
- Nomor rekening bank
- Alamat untuk amplop langsung
- Link wishlist Anda

### Customisasi Tema Warna
Edit file `css/style.css` untuk mengubah warna:

```css
:root {
    --primary-brown: #8B6F47;    /* Warna coklat utama */
    --dark-brown: #5C4D3F;       /* Coklat gelap */
    --light-brown: #D4A574;      /* Coklat terang */
    --cream-white: #F5F1E8;      /* Krem putih */
    --pure-white: #FFFFFF;       /* Putih murni */
}
```

## 🗄️ Database Structure

### Tabel: `wishes`
- `id` - ID ucapan (Auto Increment)
- `guest_name` - Nama tamu
- `wish_text` - Isi ucapan/doa
- `created_at` - Waktu pengiriman (Auto Timestamp)

### Tabel: `gallery`
- `id` - ID foto (Auto Increment)
- `image_filename` - Nama file foto
- `image_caption` - Keterangan foto
- `created_at` - Waktu ditambahkan (Auto Timestamp)

## 🎯 Sections Dalam Website

1. **Beranda** - Foto pre-wed dan nama pengantin
2. **Hitung Mundur** - Countdown timer otomatis
3. **Acara** - Tanggal, waktu, dan lokasi pernikahan
4. **Galeri** - Koleksi foto pre-wedding
5. **Ucapan** - Form untuk mengirim doa dan ucapan
6. **Hadiah** - Informasi cara memberikan hadiah
7. **Terima Kasih** - Pesan penutup

## 📱 Responsive Breakpoints

- Desktop: 1024px ke atas
- Tablet: 768px - 1023px
- Mobile: 480px - 767px
- Extra Small: Di bawah 480px

## 🔒 Keamanan

File ini menggunakan:
- `htmlspecialchars()` - Mencegah XSS (Cross-Site Scripting)
- `real_escape_string()` - Mencegah SQL Injection
- Input validation untuk semua form

## 💡 Tips & Saran

1. **Foto Pre-wed**: Gunakan foto berkualitas tinggi (min 1200x1200px)
2. **Font Elegance**: Font default sudah optimal, tapi bisa ditambah Google Fonts
3. **Musik Latar**: Bisa ditambahkan dengan `<audio>` tag di section header
4. **Share ke Sosial Media**: Tambahkan meta tags untuk preview yang cantik
5. **Analytics**: Bisa terintegrasi dengan Google Analytics untuk tracking

## 🚀 Pengembangan Lebih Lanjut

Fitur tambahan yang bisa ditambahkan:
- Admin panel untuk manage foto dan ucapan
- Guest book dengan foto profil
- RSVP confirmation system
- Video pre-wedding
- Live countdown dengan notifikasi
- Integration dengan Spotify untuk musik latar
- Multiple language support
- Payment gateway untuk hadiah digital

## ❓ Troubleshooting

### Database tidak terbuat otomatis
- Pastikan MySQL/MariaDB berjalan
- Cek kredensial di `config.php`
- Pastikan permissions sudah benar

### Form ucapan tidak berfungsi
- Pastikan folder `/api/` ada
- Check browser console untuk error message
- Pastikan database connection berhasil

### Foto tidak tampil
- Pastikan file foto ada di folder `/images/`
- Format nama file harus sesuai di database
- Check permission folder images

## 📄 Lisensi

Website ini dibuat untuk keperluan personal dan dapat dimodifikasi sesuai kebutuhan.

## 🎉 Selamat Menjalankan!

Semoga website undangan pernikahan Anda menjadi kesan indah bagi tamu undangan. Sukses untuk pernikahan impian Anda! 💕

---

**Dibuat dengan ❤️ untuk momen spesial Anda**
