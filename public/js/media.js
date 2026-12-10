function charger_medias(critere, csrf) {

    const data = new FormData();
    data.append('tri', critere);
    data.append('csrf_token', csrf);
    const url = `/admin/media/endpoint/sort.php`;

    fetch(url, { method: 'POST', body: data })
        .then(response => response.json())
        .then(data => {
            document.getElementById('media-grid').innerHTML = data.html;
        })
        .catch(error => {
            console.error('Erreur lors du tri :', error);
            show_message('Erreur lors du tri.', 'danger');
        });
}

document.querySelectorAll('.item-media').forEach(function(lien) {
    lien.addEventListener('click', function(event) {
        event.preventDefault();
        const critere = this.textContent.trim() === 'Date' ? 'created_at' : 'titre'; // critere = Date ou created_at si non par défaut = titre
        charger_medias(critere, this.dataset.csrf);
    });
});

function remove_media(id, csrf) {
    if (!confirm('Supprimer ce média définitivement ?')) {
        return;
    }

    const data = new FormData();
    data.append('id', id);
    data.append('csrf_token', csrf);
    const url = `/admin/media/endpoint/delete.php`;

    fetch(url, { method: 'POST', body: data })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
             const media = document.querySelector(`[data-id="${id}"]`);
               media.remove();
               show_message('Suppression réussie.', 'success');
            } else {
                show_message('La suppression a échoué.', 'danger');
            }
        });
}



