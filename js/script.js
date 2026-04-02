document.addEventListener('DOMContentLoaded', function() {

    // Mobile Menu (Hamburger)
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }

    // Sticky Navbar on Scroll
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.style.background = '#ffffff';
                navbar.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.1)';
            } else {
                // This part is tricky because the hero section has a background
                // We'll make it consistently white for simplicity on all pages
                // On the homepage, it might start transparent and change on scroll
                // For now, a consistent white background is cleaner across all pages
                 navbar.style.background = '#ffffff';
                 navbar.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.1)';
            }
        });
    }


    // Contact Form Simulation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = this.querySelector('input[name="name"]').value;
            const email = this.querySelector('input[name="email"]').value;
            const message = this.querySelector('textarea[name="message"]').value;

            if (name && email && message) {
                alert('Terima kasih, ' + name + '! Pesan Anda telah "dikirim". Ini adalah simulasi.');
                this.reset();
            } else {
                alert('Harap isi semua kolom yang wajib diisi.');
            }
        });
    }

});
