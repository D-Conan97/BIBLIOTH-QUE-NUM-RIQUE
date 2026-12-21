document.addEventListener('DOMContentLoaded', function () {
    const MAX_GENRES = 5;
    const form = document.getElementById('form-choisir-genre');
    if (!form) return;

    const checkboxes = form.querySelectorAll('input[name="genres[]"]');
    const counter = document.getElementById('genre-counter');
    const submitBtn = document.getElementById('btn-valider-genres');

    function updateSelection() {
        const checked = Array.from(checkboxes).filter(cb => cb.checked);
        const count = checked.length;

        const label = count > 1 ? 'genres sélectionnés' : 'genre sélectionné';
        if (counter) {
            counter.textContent = `${count} / ${MAX_GENRES} ${label}`;
            counter.className = 'badge rounded-pill fs-6 px-3 py-2 ' + (
                count === 0 ? 'bg-secondary' : (count === MAX_GENRES ? 'bg-success' : 'bg-primary')
            );
        }

        if (submitBtn) {
            submitBtn.disabled = (count === 0);
        }

        const limitReached = count >= MAX_GENRES;
        checkboxes.forEach(cb => {
            const card = form.querySelector(`label[for="${cb.id}"]`);
            if (!cb.checked) {
                cb.disabled = limitReached;
                if (card) {
                    card.classList.toggle('opacity-50', limitReached);
                    card.style.cursor = limitReached ? 'not-allowed' : 'pointer';
                }
            }
        });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelection));
    updateSelection();
});