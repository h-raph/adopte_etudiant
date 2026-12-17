document.querySelectorAll('[data-confirmer-admin]').forEach((formulaire) => {
    formulaire.addEventListener('submit', (event) => {
        if (!window.confirm(formulaire.dataset.confirmerAdmin)) {
            event.preventDefault();
        }
    });
});

document.addEventListener('click', (event) => {
    document.querySelectorAll('.admin-menu[open]').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.removeAttribute('open');
        }
    });
});
