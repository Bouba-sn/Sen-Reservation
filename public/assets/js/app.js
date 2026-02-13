/**
 * Sen Reservation - JavaScript
 */

// Recherche AJAX
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const servicesList = document.getElementById('servicesList');

    if (searchInput && searchResults && servicesList) {
        let timeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const q = this.value.trim();
            if (q.length < 2) {
                searchResults.innerHTML = '';
                servicesList.style.display = '';
                return;
            }
            timeout = setTimeout(() => {
                fetch((window.APP_BASE || '') + '/service/search?q=' + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(data => {
                        if (data.services && data.services.length > 0) {
                            searchResults.innerHTML = '<div class="alert alert-info mb-3">Résultats en direct (cliquez pour voir)</div>';
                            const ul = document.createElement('ul');
                            ul.className = 'list-group';
                            data.services.forEach(s => {
                                const li = document.createElement('li');
                                li.className = 'list-group-item list-group-item-action';
                                li.innerHTML = '<a href="' + s.url + '">' + escapeHtml(s.title) + ' - ' + s.price + ' FCFA</a>';
                                ul.appendChild(li);
                            });
                            searchResults.appendChild(ul);
                            servicesList.style.display = 'none';
                        } else {
                            searchResults.innerHTML = '<div class="alert alert-warning">Aucun résultat</div>';
                            servicesList.style.display = 'none';
                        }
                    })
                    .catch(() => {
                        searchResults.innerHTML = '';
                        servicesList.style.display = '';
                    });
            }, 300);
        });
        searchInput.addEventListener('blur', function() {
            setTimeout(() => {
                if (!searchResults.contains(document.activeElement)) {
                    searchResults.innerHTML = '';
                    servicesList.style.display = '';
                }
            }, 200);
        });
    }
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
