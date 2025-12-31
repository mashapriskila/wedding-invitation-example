# 🎊 MULAI DARI SINI!

**Selamat datang!** Website undangan pernikahan Anda sudah siap. Ikuti panduan ini untuk memulai.

---

## 🚀 3 LANGKAH SETUP (5 MENIT)

### 1️⃣ Edit `config.php`

Buka file `config.php` dan ubah 5 baris ini:

```php
define('GROOM_NAME', 'GANTI NAMA LAKI-LAKI');
define('BRIDE_NAME', 'GANTI NAMA PEREMPUAN');
define('WEDDING_DATE', '2026-06-15');    // Format: YYYY-MM-DD
define('WEDDING_TIME', '14:00');         // Format: HH:MM
define('WEDDING_LOCATION', 'GANTI DENGAN ALAMAT LENGKAP');
```

**Contoh:**
```php
define('GROOM_NAME', 'Ahmad Dwiputra');
define('BRIDE_NAME', 'Siti Nurhaliza');
define('WEDDING_DATE', '2026-06-20');
define('WEDDING_TIME', '14:00');
define('WEDDING_LOCATION', 'Gedung Taman Impian Jaya, Jl. Gatot Subroto No. 1, Jakarta Selatan');
```

✅ **DONE!**

---

### 2️⃣ Upload Foto Pre-Wed

1. Siapkan foto pre-wedding Anda (format JPG atau PNG)
2. Rename menjadi: `couple.jpg`
3. Copy ke folder: `/images/`
4. Path lengkap: `images/couple.jpg`

✅ **DONE!**

---

### 3️⃣ Akses Website

1. Pastikan Apache & MySQL berjalan
2. Buka browser
3. Akses: `http://localhost/wedding-invitation-example/`
4. Selesai! Website sudah live! 🎉

✅ **DONE!**

---

## 📋 OPTIONAL: EDIT INFO HADIAH

Di file `index.php`, cari bagian `#gifts` dan ubah:

```html
<div class="gift-method">
    <div class="gift-label">💳 Transfer Bank</div>
    <div class="gift-details">
        BCA: 1234567890          ← GANTI NOMOR
        <br>
        <small>a/n Nama Anda</small>  ← GANTI NAMA
    </div>
</div>
```

---

## 🎨 OPTIONAL: UBAH WARNA

Edit `css/style.css`, ubah warna di bagian `:root`:

```css
:root {
    --primary-brown: #8B6F47;    /* Coklat utama - UBAH INI */
    --dark-brown: #5C4D3F;       /* Coklat gelap - UBAH INI */
    --light-brown: #D4A574;      /* Coklat terang - UBAH INI */
}
```

Gunakan color picker: https://htmlcolorcodes.com/

---

## 📁 STRUKTUR FILE

```
wedding-invitation-example/
├── index.php           ← Main file (halaman utama)
├── config.php          ← EDIT INI! (nama, tanggal, lokasi)
├── functions.php       ← Database functions
├── css/style.css       ← Styling (optional edit)
├── js/script.js        ← Countdown timer
├── api/add_wish.php    ← API endpoint
├── images/
│   └── couple.jpg      ← UPLOAD FOTO ANDA DI SINI!
└── DOKUMENTASI/
    ├── QUICK_START.md          ← Panduan quick
    ├── PANDUAN_INSTALASI.md    ← Panduan lengkap
    ├── SETUP_CHECKLIST.md      ← Checklist verifikasi
    ├── TROUBLESHOOTING.md      ← Masalah & solusi
    └── README.md               ← Dokumentasi detail
```

---

## ✨ FITUR WEBSITE

✅ **Foto Pre-Wed** - Header dengan foto pengantin  
✅ **Countdown Timer** - Hitung mundur otomatis ke hari H  
✅ **Informasi Acara** - Tanggal, waktu, lokasi pernikahan  
✅ **Galeri Foto** - Tampilkan kumpulan foto pre-wed  
✅ **Form Ucapan** - Tamu bisa kirim doa & ucapan  
✅ **Info Hadiah** - Cara memberikan hadiah/amplop  
✅ **Menu Navigasi** - Menu di bawah untuk navigasi  
✅ **Responsive Design** - Mobile, tablet, desktop friendly  
✅ **White & Brown Theme** - Tema aesthetic elegan  

---

## 🔍 VERIFIKASI WEBSITE

Buka `http://localhost/wedding-invitation-example/` dan pastikan:

- [ ] Halaman muncul dengan benar
- [ ] Foto pre-wed terlihat
- [ ] Nama pengantin benar
- [ ] Countdown timer berjalan
- [ ] Menu di bawah berfungsi
- [ ] Form ucapan bisa diisi

---

## ❓ HELP & SUPPORT

**Jika ada masalah:**
1. Baca file `TROUBLESHOOTING.md` (trouble shooting guide)
2. Baca file `PANDUAN_INSTALASI.md` (setup guide)
3. Lihat `SETUP_CHECKLIST.md` untuk verifikasi

**Jika ada error saat akses:**
1. Pastikan Apache & MySQL running
2. Cek folder path benar
3. Buka Console Browser (F12) cek error

**Jika foto tidak muncul:**
1. Pastikan file `couple.jpg` di folder `/images/`
2. Hard refresh browser (Ctrl+F5)
3. Cek nama file (case-sensitive!)

---

## 🌐 DEPLOYMENT (OPTIONAL)

Jika ingin share ke tamu via internet:

1. **Beli Hosting** - Pilih hosting PHP + MySQL (Hostinger, Domainesia, dll)
2. **Upload Files** - Via FTP upload semua file
3. **Update Database** - Ubah config.php dengan kredensial hosting
4. **Test** - Akses via domain Anda
5. **Share** - Share link ke WhatsApp tamu

---

## 💡 TIPS PENTING

✅ Pastikan foto pre-wed berkualitas tinggi (min 600x600px)  
✅ Jangan hapus atau ubah nama file penting (functions.php, script.js)  
✅ Backup config.php sebelum ubah data besar  
✅ Test di mobile sebelum share ke tamu  
✅ Update data hadiah dengan benar  

---

## 📞 FILE PENTING

| File | Fungsi | Edit? |
|------|--------|-------|
| config.php | Konfigurasi data pernikahan | ✅ EDIT |
| index.php | Halaman utama | ✅ EDIT |
| images/couple.jpg | Foto pre-wed | ✅ UPLOAD |
| css/style.css | Styling & warna | ⚠️ OPSIONAL |
| functions.php | Database logic | ❌ JANGAN |
| js/script.js | Countdown timer | ❌ JANGAN |

---

## 🎯 NEXT STEPS

1. ✅ Edit `config.php`
2. ✅ Upload `couple.jpg`
3. ✅ Update hadiah info
4. ✅ Test website
5. ✅ Test di mobile
6. ✅ Share ke tamu!

---

## 🎉 SELESAI!

Website undangan pernikahan Anda sudah **READY TO GO**!

Cukup ikuti 3 langkah di atas, dan website sudah bisa digunakan.

**Total waktu: ~15 menit!** ⚡

Untuk detail lebih lanjut, lihat dokumentasi lengkap di folder dokumentasi.

---

**Sukses untuk hari istimewa Anda!** 💕👰🤵

*Wassalamu'alaikum Warahmatullahi Wabarakatuh* 🤲✨

---

**Questions?** Lihat:
- 📖 README.md - Dokumentasi lengkap
- ⚡ QUICK_START.md - Quick guide
- 🔧 TROUBLESHOOTING.md - Problem solving
- ✅ SETUP_CHECKLIST.md - Verification
