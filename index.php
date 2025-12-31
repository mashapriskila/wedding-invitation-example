<?php
require_once 'config.php';
require_once 'functions.php';

// Get wishes and gallery images
$wishes = getAllWishes();
$galleryImages = getGalleryImages();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo GROOM_NAME; ?> & <?php echo BRIDE_NAME; ?> - Wedding Invitation</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <!-- Header Section -->
        <section id="header">
            <div class="hero-content">
                <img src="images/couple.jpg" alt="Foto Pre-wed" class="hero-image">
                
                <div class="names-container">
                    <h1><?php echo GROOM_NAME; ?></h1>
                    <div class="names-separator"></div>
                    <h1><?php echo BRIDE_NAME; ?></h1>
                </div>
                
                <p class="subtitle">Dengan memohon rahmat dan ridho Allah SWT,</p>
                <p class="subtitle">Kami mengundang Anda merayakan pernikahan kami</p>
            </div>
        </section>

        <!-- Countdown Section -->
        <section id="countdown">
            <div class="countdown-container">
                <h2>Hitung Mundur</h2>
                <div class="countdown-timer">
                    <div class="countdown-item">
                        <div class="countdown-number">0</div>
                        <div class="countdown-label">Hari</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number">0</div>
                        <div class="countdown-label">Jam</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number">0</div>
                        <div class="countdown-label">Menit</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number">0</div>
                        <div class="countdown-label">Detik</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Location Section -->
        <section id="location">
            <div class="location-container">
                <h2>Acara Pernikahan</h2>
                
                <div class="location-info">
                    <div class="location-item">
                        <div class="location-label">📅 Tanggal</div>
                        <div class="location-value"><?php echo formatDateIndonesian(WEDDING_DATE); ?></div>
                    </div>
                    
                    <div class="location-item">
                        <div class="location-label">⏰ Waktu</div>
                        <div class="location-value"><?php echo WEDDING_TIME; ?> WIB</div>
                    </div>
                    
                    <div class="location-item">
                        <div class="location-label">📍 Lokasi</div>
                        <div class="location-value"><?php echo WEDDING_LOCATION; ?></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section id="gallery">
            <div class="gallery-container">
                <h2>Galeri Pre-Wedding</h2>
                
                <div class="gallery-grid">
                    <?php if (!empty($galleryImages)): ?>
                        <?php foreach ($galleryImages as $image): ?>
                            <div class="gallery-item">
                                <img src="images/<?php echo htmlspecialchars($image['image_filename']); ?>" 
                                     alt="<?php echo htmlspecialchars($image['image_caption']); ?>">
                                <?php if (!empty($image['image_caption'])): ?>
                                    <div class="gallery-caption">
                                        <?php echo htmlspecialchars($image['image_caption']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="placeholder-gallery">
                            Galeri Pre-Wedding Akan Ditampilkan di Sini<br>
                            <small style="font-size: 0.8em; margin-top: 10px;">(Silakan upload foto pre-wed ke folder /images)</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Wishes Section -->
        <section id="wishes">
            <div class="wishes-container">
                <h2>Doa & Ucapan</h2>
                
                <div class="wish-form">
                    <form id="wishForm">
                        <div class="form-group">
                            <label for="guestName">Nama Anda</label>
                            <input type="text" id="guestName" name="guest_name" required placeholder="Masukkan nama Anda">
                        </div>
                        
                        <div class="form-group">
                            <label for="wishText">Doa & Ucapan</label>
                            <textarea id="wishText" name="wish_text" required placeholder="Berikan doa dan ucapan terbaik Anda..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit">Kirim Ucapan</button>
                    </form>
                </div>
                
                <div class="wishes-display">
                    <?php if (!empty($wishes)): ?>
                        <h3>Ucapan Dari Tamu Kami</h3>
                        <?php foreach ($wishes as $wish): ?>
                            <div class="wish-item">
                                <div class="wish-name">💝 <?php echo htmlspecialchars($wish['guest_name']); ?></div>
                                <div class="wish-text">"<?php echo htmlspecialchars($wish['wish_text']); ?>"</div>
                                <div class="wish-date"><?php echo date('d M Y H:i', strtotime($wish['created_at'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-wishes">
                            <p>Belum ada ucapan. Jadilah yang pertama memberikan doa dan ucapan! 💕</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Gifts Section -->
        <section id="gifts">
            <div class="gifts-container">
                <h2>Hadiah & Amplop</h2>
                
                <div class="gift-info">
                    <div class="gift-method">
                        <div class="gift-label">💳 Transfer Bank</div>
                        <div class="gift-details">
                            BCA: 1234567890<br>
                            <small style="font-size: 0.8em; color: var(--text-light);">a/n Nama Penerima</small>
                        </div>
                    </div>
                    
                    <div class="gift-method">
                        <div class="gift-label">💰 Amplop Langsung</div>
                        <div class="gift-details">
                            Alamat: Jl. Contoh No. 123, Kota, Indonesia<br>
                            <small style="font-size: 0.8em; color: var(--text-light);">Diberikan langsung saat acara</small>
                        </div>
                    </div>
                    
                    <div class="gift-method">
                        <div class="gift-label">🎁 Wishlist</div>
                        <div class="gift-details">
                            Kunjungi: <a href="#" style="color: var(--light-brown); text-decoration: underline;">www.wishlist-kami.com</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer/Thank You Section -->
        <section id="footer">
            <div class="footer-content">
                <h2>Terima Kasih</h2>
                <p>Atas kehadiran, doa, dan dukungan Anda dalam hari istimewa kami.</p>
                <p>Kehadiran Anda adalah anugerah yang sangat berarti bagi kami.</p>
                <p>Dengan sepenuh hati, kami mengucapkan jazakallahu khairon katsiron.</p>
                <div class="footer-names">
                    <?php echo GROOM_NAME; ?> & <?php echo BRIDE_NAME; ?>
                </div>
                <p style="margin-top: 30px; font-size: 0.95em; color: rgba(245, 241, 232, 0.7);">
                    Wassalamu'alaikum Warahmatullahi Wabarakatuh
                </p>
            </div>
        </section>
    </main>

    <!-- Navigation -->
    <nav>
        <a href="#header">Beranda</a>
        <a href="#countdown">Hitung Mundur</a>
        <a href="#location">Acara</a>
        <a href="#gallery">Galeri</a>
        <a href="#wishes">Ucapan</a>
        <a href="#gifts">Hadiah</a>
    </nav>

    <script src="js/script.js"></script>
</body>
</html>
