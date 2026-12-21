document.addEventListener('DOMContentLoaded', function () {
    // 1. Confirmation (prompt/confirm) avant toute action sensible (suppression, refus, etc.)
    const confirmForms = document.querySelectorAll('form[data-confirm]');
    confirmForms.forEach(function (form) {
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
                alert('Veuillez sélectionner au moins un genre avant de continuer.');
            }
        });
    }

    // 3. Validation du motif de refus sur moderation/index.blade.php (RG6)
    const refusForms = document.querySelectorAll('form.form-refus-depot');
    refusForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const input = form.querySelector('input[name="motif_refus"]');
            if (!input || input.value.trim().length < 3) {
                event.preventDefault();
                alert('Veuillez saisir un motif de refus (au moins 3 caractères).');
                if (input) input.focus();
            }
        });
    });

    // 4. Disparition automatique des messages de succès après 4 secondes
    const successAlerts = document.querySelectorAll('.alert-success');
    successAlerts.forEach(function (alertBox) {
        setTimeout(function () {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            setTimeout(() => alertBox.remove(), 500);
        }, 4000);
    });
});