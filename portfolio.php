<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - PT Inovasi Teknologi Nusantara</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <main style="padding-top: 70px;">
        <!-- Portfolio Section -->
        <section id="portfolio" class="section">
            <div class="container">
                <h2 class="section-title">Portofolio Proyek Kami</h2>
                <div class="portfolio-grid">
                    <!-- Portfolio Item 1 -->
                    <div class="portfolio-item">
                        <img src="assets/portfolio-1.jpeg" alt="Proyek 1">
                        <div class="portfolio-overlay">
                            <h3>Pengembangan Sistem E-commerce</h3>
                            <p>Platform marketplace untuk brand fashion ternama.</p>
                        </div>
                    </div>
                    <!-- Portfolio Item 2 -->
                    <div class="portfolio-item">
                        <img src="assets/portfolio-2.jpeg" alt="Proyek 2">
                        <div class="portfolio-overlay">
                            <h3>Aplikasi Mobile Logistik</h3>
                            <p>Aplikasi untuk tracking dan manajemen pengiriman barang.</p>
                        </div>
                    </div>
                    <!-- Portfolio Item 3 -->
                    <div class="portfolio-item">
                        <img src="assets/portfolio-3.jpeg" alt="Proyek 3">
                        <div class="portfolio-overlay">
                            <h3>Website Company Profile</h3>
                            <p>Desain ulang website untuk perusahaan properti.</p>
                        </div>
                    </div>
                    <!-- Portfolio Item 4 -->
                    <div class="portfolio-item">
                        <img src="assets/portfolio-4.jpeg" alt="Proyek 4">
                        <div class="portfolio-overlay">
                            <h3>Implementasi Cloud</h3>
                            <p>Migrasi infrastruktur ke AWS untuk startup edutech.</p>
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
