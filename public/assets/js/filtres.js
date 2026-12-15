const filtres = document.querySelector('#filtres');
const boutonFiltres = document.querySelector('[data-ouvrir-filtres]');

if (filtres && boutonFiltres) {
    boutonFiltres.addEventListener('click', () => {
        filtres.showModal();
    });

    filtres.querySelector('[data-fermer-filtres]').addEventListener('click', () => {
        filtres.close();
    });

    filtres.addEventListener('click', (event) => {
        if (event.target === filtres) {
            filtres.close();
        }
    });
}
