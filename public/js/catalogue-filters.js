document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-soumission des filtres au changement
    const filterForm = document.querySelector('form[action*="/livres"]');
    if (filterForm) {
        const autoSubmitFields = filterForm.querySelectorAll('#genre, #langue, #preferences');
        autoSubmitFields.forEach(field => {
            field.addEventListener('change', function () {
                filterForm.submit();
            });
        });
    }

    // 2. Image de secours si une couverture Gutendex échoue à charger
    document.querySelectorAll('.card-img-top').forEach(img => {
        img.addEventListener('error', function () {
            const placeholder = document.createElement('div');
            placeholder.className = 'bg-secondary text-white d-flex flex-column align-items-center justify-content-center';
            placeholder.style.height = '220px';
            placeholder.innerHTML = '<span class="fs-1 mb-1">📖</span><span class="small fw-semibold">Couverture indisponible</span>';
            this.replaceWith(placeholder);
        }, { once: true });
    });

});