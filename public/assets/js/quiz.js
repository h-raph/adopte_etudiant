const podium = document.querySelector('[data-podium]');

if (podium) {
    const cartes = [...podium.querySelectorAll('[data-carte-podium]')];
    const places = [0, -1, 1];
    let actif = 0;
    const mobile = window.matchMedia('(max-width: 639px)');

    const mettreDevant = (carte) => {
        actif = places[cartes.indexOf(carte)];
        cartes.forEach((autre, index) => {
            const decalage = places[index] - actif;
            autre.style.setProperty('--decalage', decalage);
            autre.style.setProperty('--distance', Math.abs(decalage));
            autre.classList.toggle('is-devant', autre === carte);
        });
    };

    let departX = 0;
    let departY = 0;

    podium.addEventListener('touchstart', (event) => {
        departX = event.touches[0].clientX;
        departY = event.touches[0].clientY;
    }, { passive: true });

    podium.addEventListener('touchend', (event) => {
        const ecartX = event.changedTouches[0].clientX - departX;
        const ecartY = event.changedTouches[0].clientY - departY;

        if (Math.abs(ecartX) < 40 || Math.abs(ecartX) < Math.abs(ecartY)) {
            return;
        }

        const suivant = Math.max(-1, Math.min(1, actif + (ecartX < 0 ? 1 : -1)));
        const carte = cartes[places.indexOf(suivant)];
        if (carte) {
            mettreDevant(carte);
        }
    });

    cartes.forEach((carte) => {
        const bouton = carte.querySelector('[data-plus]');

        carte.addEventListener('mouseenter', () => {
            if (!mobile.matches) {
                mettreDevant(carte);
            }
        });
        carte.addEventListener('focusin', () => {
            if (!mobile.matches) {
                mettreDevant(carte);
            }
        });

        carte.addEventListener('click', (event) => {
            if (mobile.matches && !carte.classList.contains('is-devant')) {
                event.preventDefault();
                event.stopPropagation();
                mettreDevant(carte);
            }
        }, true);

        carte.querySelector('.profil__infos').addEventListener('click', (event) => {
            if (event.target.closest('a, .profil__boutons')) {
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

    const fermer = (carte) => {
        const bouton = carte.querySelector('[data-plus]');

        carte.classList.remove('is-ouverte');
        carte.style.setProperty('--ouverture', '0px');
        bouton.setAttribute('aria-expanded', 'false');
        bouton.textContent = 'Voir la description';
    };

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-carte-podium], a, button, input, label, select, textarea, header, footer, nav, dialog')) {
            return;
        }

        cartes.forEach(fermer);
        mettreDevant(cartes[0]);
    });

    mettreDevant(cartes[0]);
}
