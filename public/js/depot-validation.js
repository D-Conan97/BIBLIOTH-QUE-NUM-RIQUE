document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-depot-livre');
    const errorBox = document.getElementById('js-errors');

    if (!form) return;

    form.addEventListener('submit', function (event) {
        const errors = [];

        const titre = document.getElementById('titre').value.trim();
        const annee = document.getElementById('annee_publication').value.trim();
        const genresSelect = document.getElementById('genres');
        const selectedGenres = Array.from(genresSelect.selectedOptions);

        if (titre.length < 2) {
            errors.push('Le titre doit contenir au moins 2 caractères.');
        }

        const nouveauGenre = document.getElementById('nouveau_genre').value.trim();

        if (selectedGenres.length === 0 && nouveauGenre === '') {
            errors.push('Veuillez choisir un genre ou en saisir un nouveau.');
        }

        if (annee !== '') {
            const anneeNum = parseInt(annee, 10);
            const currentYear = new Date().getFullYear();
            if (isNaN(anneeNum) || anneeNum < 1000 || anneeNum > currentYear) {
                errors.push(`L'année de publication doit être comprise entre 1000 et ${currentYear}.`);
            }
        }

        if (errors.length > 0) {
            event.preventDefault();
            errorBox.innerHTML = '<ul class="mb-0">' + errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
            errorBox.classList.remove('d-none');
        } else {
            errorBox.classList.add('d-none');
        }
    });
});