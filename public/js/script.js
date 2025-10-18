 // Efeito de scroll na navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Animação de aparecimento dos elementos ao scrollar
        function checkVisibility() {
            const cards = document.querySelectorAll('.card');
            const vehicleContent = document.querySelector('.vehicle-content');
            const vehicleImage = document.querySelector('.vehicle-image');
            
            cards.forEach(card => {
                const cardPosition = card.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if (cardPosition < screenPosition) {
                    card.classList.add('visible');
                }
            });
            
            const vehicleContentPosition = vehicleContent.getBoundingClientRect().top;
            const vehicleImagePosition = vehicleImage.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (vehicleContentPosition < screenPosition) {
                vehicleContent.classList.add('visible');
            }
            
            if (vehicleImagePosition < screenPosition) {
                vehicleImage.classList.add('visible');
            }
        }

        window.addEventListener('scroll', checkVisibility);
        window.addEventListener('load', checkVisibility);

        // Smooth scrolling para links internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });
        const music = document.getElementById('bgMusic');
  const btn = document.getElementById('muteBtn');

  let isPlaying = false;

  btn.addEventListener('click', () => {
    if (!isPlaying) {
      music.play();
      btn.textContent = '🔇 Mutar som';
      btn.classList.remove('muted');
      isPlaying = true;
    } else {
      music.pause();
      btn.textContent = '🔊 Ligar som';
      btn.classList.add('muted');
      isPlaying = false;
    }
  });