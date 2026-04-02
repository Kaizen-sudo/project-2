<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - PT Inovasi Teknologi Nusantara</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <main style="padding-top: 70px;">
        <!-- Contact Section -->
        <section id="contact" class="section">
            <div class="container">
                <h2 class="section-title">Hubungi Kami</h2>
                <div class="contact-grid">
                    <!-- Contact Form -->
                    <div class="contact-form">
                        <h3>Kirimkan Pesan</h3>
                        <form id="contactForm">
                            <div class="form-group">
                                <input type="text" name="name" placeholder="Nama Anda" required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Email Anda" required>
                            </div>
                            <div class="form-group">
                                <textarea name="message" placeholder="Pesan Anda" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        </form>
                    </div>
                    <!-- Contact Info -->
                    <div class="contact-info">
                        <h3>Informasi Kontak</h3>
                        <p><i class="fas fa-map-marker-alt"></i> Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan, Indonesia</p>
                        <p><i class="fas fa-phone"></i> (021) 123-4567</p>
                        <p><i class="fas fa-envelope"></i> info@inovasiteknologi.com</p>
                        <div class="socials">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                        <div class="map-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8198668147688!3d-6.194741395514787!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f42c92c1a75d%3A0x6b4f8133fcfd84d3!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1678886335123!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>
</body>
</html>
