document.addEventListener('DOMContentLoaded', function () {
    //  Confirmation avant toute action sensible (suppression, refus, etc.)
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.getAttribute('data-confirm') || 'Êtes-vous sûr de vouloir continuer ?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    

    // Validation du motif de refus sur moderation/index.blade.php 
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

    //  Anti double-soumission sur les formulaires validés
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

});