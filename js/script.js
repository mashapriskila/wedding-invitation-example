// Countdown Timer
function initCountdown() {
    const weddingDate = new Date('<?php echo WEDDING_DATE; ?>').getTime();

    const countdownInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = weddingDate - now;

        if (distance < 0) {
            clearInterval(countdownInterval);
            document.querySelectorAll('.countdown-item').forEach(item => {
                item.textContent = 'Hari ini adalah hari istimewa!';
            });
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const countdownItems = document.querySelectorAll('.countdown-item');
        if (countdownItems.length >= 4) {
            countdownItems[0].innerHTML = '<div class="countdown-number">' + days + '</div><div class="countdown-label">Hari</div>';
            countdownItems[1].innerHTML = '<div class="countdown-number">' + hours + '</div><div class="countdown-label">Jam</div>';
            countdownItems[2].innerHTML = '<div class="countdown-number">' + minutes + '</div><div class="countdown-label">Menit</div>';
            countdownItems[3].innerHTML = '<div class="countdown-number">' + seconds + '</div><div class="countdown-label">Detik</div>';
        }
    }, 1000);
}

// Form Submission
document.addEventListener('DOMContentLoaded', function() {
    initCountdown();

    const wishForm = document.getElementById('wishForm');
    if (wishForm) {
        wishForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('api/add_wish.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    wishForm.reset();
                    // Reload wishes
                    location.hash = '#wishes';
                    setTimeout(() => location.reload(), 500);
                } else {
                    alert('Gagal menambahkan ucapan. Silahkan coba lagi.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Silahkan coba lagi.');
            });
        });
    }

    // Smooth scroll for navigation
    document.querySelectorAll('nav a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
});

// Light animation on scroll
window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        const rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            section.style.opacity = '1';
            section.style.transform = 'translateY(0)';
        }
    });
});
