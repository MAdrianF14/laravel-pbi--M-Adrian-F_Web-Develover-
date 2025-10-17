document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav'); 

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('open');
            
            if (mainNav.classList.contains('open')) {
                menuToggle.textContent = '✕'; 
            } else {
                menuToggle.textContent = '☰'; 
            }
        });

        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (mainNav.classList.contains('open') && window.innerWidth <= 768) { 
                    mainNav.classList.remove('open');
                    menuToggle.textContent = '☰';
                }
            });
        });
    }

    const contactForm = document.querySelector('#kontak form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {

            event.preventDefault(); 
            
            const nama = document.getElementById('nama').value.trim();
            const email = document.getElementById('email').value.trim();
            const pesan = document.getElementById('pesan').value.trim();

            let isValid = true;
            let errorMessage = [];

            if (nama.length < 3) {
                isValid = false;
                errorMessage.push('Nama harus diisi minimal 3 karakter.');
            }


            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 
            if (!emailRegex.test(email)) {
                isValid = false;
                errorMessage.push('Email harus diisi dengan format yang valid (contoh: user@domain.com).');
            }

            if (pesan.length < 10) {
                isValid = false;
                errorMessage.push('Pesan harus diisi minimal 10 karakter.');
            }

            if (isValid) {

                alert('Pesan berhasil dikirim! (Simulasi Pengiriman)\nNama: ' + nama + '\nEmail: ' + email);
                contactForm.reset(); 
            } else {
                alert('Validasi Gagal:\n' + errorMessage.join('\n'));
            }
        });
    }
    
    console.log("script.js berhasil dimuat. Interaktivitas siap!");
});