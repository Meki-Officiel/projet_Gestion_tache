/**
 * Gestion des transitions de page
 * Ce script permet d'avoir des transitions fluides lors du changement de page
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Sélectionner tous les liens de navigation
    const navLinks = document.querySelectorAll('.nav-link, a[href*="?page="]');
    const mainContent = document.querySelector('#layoutSidenav_content main');
    
    // Si on veut une transition de page complète
    if (mainContent) {
        // Ajouter la classe pour l'animation initiale
        mainContent.classList.add('page-transition');
    }
    
    // Marquer le lien actif dans la navigation
    markActiveLink();
    
    // Fonction pour marquer le lien actif
    function markActiveLink() {
        // Récupérer le paramètre de page actuel
        const urlParams = new URLSearchParams(window.location.search);
        const currentPage = urlParams.get('page') || 'accuielle';
        
        // Parcourir tous les liens de navigation
        navLinks.forEach(link => {
            // Retirer la classe active
            link.classList.remove('active');
            
            // Vérifier si ce lien correspond à la page actuelle
            const linkUrl = new URL(link.href, window.location.origin);
            const linkParams = new URLSearchParams(linkUrl.search);
            const linkPage = linkParams.get('page');
            
            if (linkPage === currentPage) {
                link.classList.add('active');
            }
        });
    }
    
    // Animation au survol des cartes
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Animation des compteurs (pour le dashboard)
    animateCounters();
    
    // Animation de la barre de progression
    animateProgressBars();
});

/**
 * Animer les compteurs (effet de comptage)
 */
function animateCounters() {
    const counters = document.querySelectorAll('.h2, .display-4');
    
    counters.forEach(counter => {
        const text = counter.textContent.trim();
        const number = parseInt(text);
        
        // Vérifier si c'est un nombre
        if (!isNaN(number) && number > 0) {
            counter.textContent = '0';
            
            const duration = 1500; // Durée de l'animation en ms
            const steps = 60;
            const increment = number / steps;
            let current = 0;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= number) {
                    counter.textContent = number;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current);
                }
            }, duration / steps);
        }
    });
}

/**
 * Animer les barres de progression
 */
function animateProgressBars() {
    const progressBars = document.querySelectorAll('.progress-bar');
    
    progressBars.forEach(bar => {
        const targetWidth = bar.style.width;
        bar.style.width = '0%';
        
        setTimeout(() => {
            bar.style.transition = 'width 2s ease-out';
            bar.style.width = targetWidth;
        }, 100);
    });
}

/**
 * Scroll smooth pour les ancres
 */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && href !== '#!') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});
