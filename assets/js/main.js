/**
 * AgriShop – main.js
 * Fonctionnalités JavaScript : navigation, panier, modales, filtres, animations
 * Auteur : [Votre Prénom NOM]
 */

// ============================================================
// 1. Menu hamburger responsive
// ============================================================
(function initHamburger() {
    const hamburger = document.getElementById('hamburger');
    const nav       = document.getElementById('mainNav');
    if (!hamburger || !nav) return;

    hamburger.addEventListener('click', function () {
        const isOpen = nav.classList.toggle('open');
        hamburger.classList.toggle('open', isOpen);
        hamburger.setAttribute('aria-expanded', isOpen);
    });

    // Fermer le menu si on clique ailleurs
    document.addEventListener('click', function (e) {
        if (!hamburger.contains(e.target) && !nav.contains(e.target)) {
            nav.classList.remove('open');
            hamburger.classList.remove('open');
            hamburger.setAttribute('aria-expanded', 'false');
        }
    });
})();


// ============================================================
// 2. Mise à jour dynamique du compteur panier
// ============================================================
function updateCartCount(newCount) {
    const badge = document.getElementById('cartCount');
    if (!badge) return;
    badge.textContent = newCount;
    // Petite animation de rebond
    badge.style.transform = 'scale(1.4)';
    setTimeout(() => { badge.style.transform = 'scale(1)'; }, 250);
}


// ============================================================
// 3. Modale de confirmation personnalisée (remplace alert())
// ============================================================
const ConfirmModal = (function () {
    let _resolve = null;
    const overlay = document.getElementById('confirmModal');
    const btnConfirm = document.getElementById('modalConfirm');
    const btnCancel  = document.getElementById('modalCancel');
    const msgEl      = document.getElementById('modalMessage');
    const titleEl    = document.getElementById('modalTitle');

    if (!overlay) return { show: () => Promise.resolve(false) };

    function close(result) {
        overlay.classList.remove('open');
        if (_resolve) { _resolve(result); _resolve = null; }
    }

    btnConfirm.addEventListener('click', () => close(true));
    btnCancel.addEventListener('click',  () => close(false));
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) close(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay.classList.contains('open')) close(false);
    });

    /**
     * Affiche la modale et retourne une Promesse
     * @param {string} message
     * @param {string} [title]
     * @returns {Promise<boolean>}
     */
    function show(message, title) {
        if (titleEl) titleEl.textContent = title || 'Confirmer';
        if (msgEl)   msgEl.textContent   = message || 'Êtes-vous sûr de vouloir effectuer cette action ?';
        overlay.classList.add('open');
        return new Promise(function (resolve) { _resolve = resolve; });
    }

    return { show };
})();

// Attacher aux boutons de suppression
document.addEventListener('click', async function (e) {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    e.preventDefault();

    const message = btn.dataset.confirm || 'Êtes-vous sûr de vouloir effectuer cette action ?';
    const title = btn.dataset.confirmTitle || undefined;
    const confirmed = await ConfirmModal.show(message, title);
    if (confirmed) {
        // Si c'est un lien, on suit l'URL
        const href = btn.getAttribute('href');
        if (href) {
            window.location.href = href;
        }
        // Si c'est dans un formulaire, on le soumet
        const form = btn.closest('form');
        if (form) form.submit();
    }
});


// ============================================================
// 4. Validation des formulaires côté client
// ============================================================
function showError(inputEl, message) {
    inputEl.classList.add('error');
    const errEl = inputEl.parentElement.querySelector('.form-error');
    if (errEl) { errEl.textContent = message; errEl.classList.add('visible'); }
}
function clearError(inputEl) {
    inputEl.classList.remove('error');
    const errEl = inputEl.parentElement.querySelector('.form-error');
    if (errEl) errEl.classList.remove('visible');
}

document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        let valid = true;

        // Réinitialiser les erreurs
        form.querySelectorAll('.form-control').forEach(clearError);

        form.querySelectorAll('[required]').forEach(function (field) {
            if (!field.value.trim()) {
                showError(field, 'Ce champ est obligatoire.');
                valid = false;
            }
        });

        // Email
        const emailField = form.querySelector('input[type="email"]');
        if (emailField && emailField.value.trim()) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value.trim())) {
                showError(emailField, 'Adresse e-mail invalide.');
                valid = false;
            }
        }

        // Mot de passe (longueur ≥ 8)
        const pwdField = form.querySelector('input[name="password"]');
        if (pwdField && pwdField.value.length > 0 && pwdField.value.length < 8) {
            showError(pwdField, 'Le mot de passe doit contenir au moins 8 caractères.');
            valid = false;
        }

        // Confirmation mot de passe
        const pwdConfirm = form.querySelector('input[name="password_confirm"]');
        if (pwdConfirm && pwdField && pwdConfirm.value !== pwdField.value) {
            showError(pwdConfirm, 'Les mots de passe ne correspondent pas.');
            valid = false;
        }

        if (!valid) e.preventDefault();
    });

    // Effacer les erreurs à la saisie
    form.querySelectorAll('.form-control').forEach(function (field) {
        field.addEventListener('input', function () { clearError(field); });
    });
});


// ============================================================
// 5. Recherche et filtrage produits en temps réel
// ============================================================
(function initCatalogueFilters() {
    const searchInput  = document.getElementById('searchInput');
    const filterSelect = document.getElementById('filterCategory');
    const cards        = document.querySelectorAll('.product-card[data-name]');
    const noResult     = document.getElementById('noResult');

    if (!searchInput && !filterSelect) return;

    function filterProducts() {
        const query    = searchInput  ? searchInput.value.toLowerCase().trim()  : '';
        const category = filterSelect ? filterSelect.value.toLowerCase().trim() : '';
        let visibleCount = 0;

        cards.forEach(function (card) {
            const name     = (card.dataset.name     || '').toLowerCase();
            const cat      = (card.dataset.category || '').toLowerCase();
            const desc     = (card.dataset.desc     || '').toLowerCase();

            const matchQuery    = !query    || name.includes(query)    || desc.includes(query);
            const matchCategory = !category || cat.includes(category);

            if (matchQuery && matchCategory) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResult) {
            noResult.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    if (searchInput)  searchInput.addEventListener('input', filterProducts);
    if (filterSelect) filterSelect.addEventListener('change', filterProducts);
})();


// ============================================================
// 6. Contrôle de quantité (page détail produit)
// ============================================================
(function initQtyControl() {
    const qtyInput = document.getElementById('qty');
    const btnMinus = document.getElementById('qtyMinus');
    const btnPlus  = document.getElementById('qtyPlus');
    if (!qtyInput || !btnMinus || !btnPlus) return;

    btnMinus.addEventListener('click', function () {
        const current = parseInt(qtyInput.value) || 1;
        if (current > 1) qtyInput.value = current - 1;
    });
    btnPlus.addEventListener('click', function () {
        const current = parseInt(qtyInput.value) || 1;
        const max = parseInt(qtyInput.max) || 99;
        if (current < max) qtyInput.value = current + 1;
    });
})();


// ============================================================
// 7. Carrousel hero (page d'accueil)
// ============================================================
(function initCarousel() {
    const slides = document.querySelectorAll('.slide');
    const dots   = document.querySelectorAll('.carousel-dots button');
    if (slides.length === 0) return;

    let current = 0;
    let interval;

    function goTo(index) {
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('active');
        current = (index + slides.length) % slides.length;
        slides[current].classList.add('active');
        if (dots[current]) dots[current].classList.add('active');
    }

    function autoPlay() {
        interval = setInterval(function () { goTo(current + 1); }, 4000);
    }

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            clearInterval(interval);
            goTo(i);
            autoPlay();
        });
    });

    autoPlay();
})();


// ============================================================
// 8. Animations au scroll (Intersection Observer)
// ============================================================
(function initScrollAnimations() {
    const elements = document.querySelectorAll('.fade-in-up');
    if (elements.length === 0 || !('IntersectionObserver' in window)) {
        elements.forEach(function (el) { el.classList.add('visible'); });
        return;
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    elements.forEach(function (el) { observer.observe(el); });
})();


// ============================================================
// 9. Prévisualisation image lors de l'upload (admin)
// ============================================================
(function initImagePreview() {
    const fileInput = document.getElementById('imageUpload');
    const preview   = document.getElementById('imagePreview');
    if (!fileInput || !preview) return;

    fileInput.addEventListener('change', function () {
        const file = fileInput.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            preview.src = '';
            preview.style.display = 'none';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
})();
