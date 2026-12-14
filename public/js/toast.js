function show_message(message, type = 'danger') {
    let container = document.getElementById('toast-container');

    // Garde-fou : si le conteneur manque (template oublié, page spéciale),
    // on le crée à la volée au lieu de faire planter l'appelant.
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.classList.add('toast', 'align-items-center', `bg-${type}`, 'border-0');
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');

    toast.innerHTML = `
        <div class="d-inline-flex">
            <div class="toast-body fs-6 p-2"></div>
            <button type="button" class="btn-close btn-close-white m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;

    // le message est injecté via textContent,
    toast.querySelector('.toast-body').textContent = message;

    container.appendChild(toast);

    const bsToast = new bootstrap.Toast(toast, { delay: 2500 });
    bsToast.show();

    // nettoyage : retire le toast du DOM une fois complètement caché
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}