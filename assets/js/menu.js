// Menu burger : ouvre / ferme le menu du header
const header = document.querySelector('.header');
const burger = document.querySelector('.burger');

if (header && burger) {
    const ouvrirMenu = (ouvert) => {
        header.classList.toggle('is-open', ouvert); // état SMACSS
        burger.setAttribute('aria-expanded', String(ouvert));
        burger.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu');
    };

    burger.addEventListener('click', () => {
        ouvrirMenu(!header.classList.contains('is-open'));
    });

    // Échap ferme le menu et redonne le focus au bouton
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && header.classList.contains('is-open')) {
            ouvrirMenu(false);
            burger.focus();
        }
    });

    // Un clic en dehors du header ferme le menu
    document.addEventListener('click', (event) => {
        if (!header.contains(event.target)) {
            ouvrirMenu(false);
        }
    });
}
