document.addEventListener('DOMContentLoaded', function () {
    // 1. Confirmation avant toute action sensible (suppression, refus, etc.)
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.getAttribute('data-confirm') || 'Êtes-vous sûr de vouloir continuer ?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // 2. Validation côté client sur choisir-genre.blade.php (au moins 1 genre coché - RG2)
    const genreForm = document.getElementById('form-choisir-genre');
    if (genreForm) {
        genreForm.addEventListener('submit', function (event) {
            const checked = genreForm.querySelectorAll('input[name="genres[]"]:checked');
            if (checked.length === 0) {
                event.preventDefault();
                window.alert('Veuillez sélectionner au moins un genre avant de continuer.');
            }
        });
    }

    // 3. Validation du motif de refus sur moderation/index.blade.php (RG6)
    document.querySelectorAll('form.form-refus-depot').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const input = form.querySelector('input[name="motif_refus"]');
            if (!input || input.value.trim().length < 3) {
                event.preventDefault();
                window.alert('Veuillez saisir un motif de refus (au moins 3 caractères).');
                if (input) {
                    input.focus();
                }
            }
        });
    });

    // 4. Anti double-soumission sur les formulaires validés
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented) {
                return;
            }
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }
            form.dataset.submitting = 'true';
            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
            }
        });
    });

    // 5. Fallback si une couverture échoue au chargement
    document.querySelectorAll('img.js-book-cover').forEach(function (img) {
        img.addEventListener('error', function () {
            if (img.dataset.fallbackApplied === 'true') {
                return;
            }
            img.dataset.fallbackApplied = 'true';
            img.classList.add('d-none');
        }, { once: true });
    });
});