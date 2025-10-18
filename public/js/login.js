// 🌐 Navbar com efeito de scroll
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    navbar.classList.toggle('scrolled', window.scrollY > 50);
});

// 🎬 Animação de elementos ao aparecer no scroll
function checkVisibility() {
    const cards = document.querySelectorAll('.card');
    const vehicleContent = document.querySelector('.vehicle-content');
    const vehicleImage = document.querySelector('.vehicle-image');
    const screenPosition = window.innerHeight / 1.3;

    cards.forEach(card => {
        if (card.getBoundingClientRect().top < screenPosition) {
            card.classList.add('visible');
        }
    });

    if (vehicleContent && vehicleContent.getBoundingClientRect().top < screenPosition) {
        vehicleContent.classList.add('visible');
    }

    if (vehicleImage && vehicleImage.getBoundingClientRect().top < screenPosition) {
        vehicleImage.classList.add('visible');
    }
}

window.addEventListener('scroll', checkVisibility);
window.addEventListener('load', checkVisibility);

// 🌀 Scroll suave para links internos
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
        e.preventDefault();
        const targetId = anchor.getAttribute('href');
        if (targetId && targetId !== '#') {
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 50, // compensar navbar
                    behavior: 'smooth'
                });
            }
        }
    });
});

// 🔐 Sistema de Login/Cadastro
const loginLink = document.getElementById('login-link');
const registerLink = document.getElementById('register-link');
const loginModal = document.getElementById('login-modal');
const registerModal = document.getElementById('register-modal');
const closeModals = document.querySelectorAll('.close-modal');
const switchToRegister = document.getElementById('switch-to-register');
const switchToLogin = document.getElementById('switch-to-login');
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');

// Função para abrir modal
function openModal(modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Função para fechar todos modais
function closeAllModals() {
    loginModal.classList.remove('active');
    registerModal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Eventos de abrir
if (loginLink) loginLink.addEventListener('click', e => {
    e.preventDefault();
    openModal(loginModal);
});
if (registerLink) registerLink.addEventListener('click', e => {
    e.preventDefault();
    openModal(registerModal);
});

// Fechar modais
closeModals.forEach(btn => btn.addEventListener('click', closeAllModals));

// Alternar entre login e cadastro
if (switchToRegister) switchToRegister.addEventListener('click', e => {
    e.preventDefault();
    loginModal.classList.remove('active');
    openModal(registerModal);
});
if (switchToLogin) switchToLogin.addEventListener('click', e => {
    e.preventDefault();
    registerModal.classList.remove('active');
    openModal(loginModal);
});

// Fechar modal ao clicar fora
window.addEventListener('click', e => {
    if (e.target === loginModal || e.target === registerModal) {
        closeAllModals();
    }
});

