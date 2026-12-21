document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('search-catalogue');
    const cards = document.querySelectorAll('.livre-card');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        const query = searchInput.value.toLowerCase().trim();

        cards.forEach(function (card) {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(query) ? '' : 'none';
        });
    });
});