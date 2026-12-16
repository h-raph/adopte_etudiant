const podium = document.querySelector('[data-podium]');

if (podium) {
    const cartes = podium.querySelectorAll('[data-carte-podium]');

    const mettreDevant = (carte) => {
        cartes.forEach((autre) => autre.classList.toggle('is-devant', autre === carte));
    };

    cartes.forEach((carte) => {
        const bouton = carte.querySelector('[data-plus]');

        carte.addEventListener('mouseenter', () => mettreDevant(carte));
        carte.addEventListener('focusin', () => mettreDevant(carte));

        carte.querySelector('.profil__infos').addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                return;
            }

            mettreDevant(carte);
            const ouverte = carte.classList.toggle('is-ouverte');
            const details = carte.querySelector('.profil__details');
            const hauteur = Math.min(details.firstElementChild.scrollHeight, parseFloat(getComputedStyle(details).maxHeight));
            carte.style.setProperty('--ouverture', ouverte ? hauteur + 'px' : '0px');
            bouton.setAttribute('aria-expanded', String(ouverte));
            bouton.textContent = ouverte ? 'Masquer la description' : 'Voir la description';
        });
    });

    mettreDevant(cartes[0]);
}
