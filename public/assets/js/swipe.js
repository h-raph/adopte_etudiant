const pile = document.querySelector('[data-pile]');
const choix = document.querySelector('[data-choix]');

if (pile && choix) {
    const champId = choix.querySelector('[name="student_id"]');
    const seuil = 100;

    let carteTenue = null;
    let departX = 0;
    let ecartX = 0;
    let aBouge = false;

    const carteDuDessus = () => {
        const cartes = pile.querySelectorAll('[data-carte]:not(.is-partie)');
        return cartes.length > 0 ? cartes[cartes.length - 1] : null;
    };

    const majFormulaire = () => {
        const carte = carteDuDessus();

        if (carte) {
            carte.classList.add('is-dessus');
            champId.value = carte.dataset.id;
        } else {
            choix.hidden = true;
        }
    };

    const envoyer = (carte, choixFait) => {
        const donnees = new FormData(choix);
        donnees.set('student_id', carte.dataset.id);
        donnees.set('choix', choixFait);

        fetch(choix.action, { method: 'POST', body: donnees, redirect: 'manual' });
    };

    const partir = (carte, choixFait) => {
        const direction = choixFait === 'non' ? -1 : 1;

        carte.classList.add('is-partie');
        carte.style.transition = 'transform .35s ease, opacity .35s ease';
        carte.style.transform = `translateX(${direction * 150}%) rotate(${direction * 25}deg)`;
        carte.style.opacity = '0';
        carte.addEventListener('transitionend', () => carte.remove(), { once: true });

        envoyer(carte, choixFait);
        majFormulaire();
    };

    choix.addEventListener('submit', (event) => {
        event.preventDefault();

        const carte = carteDuDessus();
        if (carte) {
            partir(carte, event.submitter ? event.submitter.value : 'suivant');
        }
    });

    pile.addEventListener('pointerdown', (event) => {
        const carte = carteDuDessus();

        if (!carte || !carte.contains(event.target) || event.target.closest('[data-favori]')) {
            return;
        }

        carteTenue = carte;
        departX = event.clientX;
        ecartX = 0;
        aBouge = false;

        carte.setPointerCapture(event.pointerId);
        carte.style.transition = 'none';
    });

    pile.addEventListener('pointermove', (event) => {
        if (!carteTenue) {
            return;
        }

        ecartX = event.clientX - departX;

        if (Math.abs(ecartX) > 5) {
            aBouge = true;
        }

        carteTenue.style.transform = `translateX(${ecartX}px) rotate(${ecartX / 15}deg)`;
        carteTenue.classList.toggle('is-oui', ecartX > seuil);
        carteTenue.classList.toggle('is-non', ecartX < -seuil);
    });

    const lacher = () => {
        if (!carteTenue) {
            return;
        }

        const carte = carteTenue;
        carteTenue = null;
        carte.classList.remove('is-oui', 'is-non');

        if (Math.abs(ecartX) > seuil) {
            partir(carte, ecartX > 0 ? 'suivant' : 'non');
            return;
        }

        carte.style.transition = 'transform .25s ease';
        carte.style.transform = '';

        if (!aBouge) {
            carte.classList.toggle('is-ouverte');
        }
    };

    pile.querySelectorAll('[data-favori]').forEach((formulaire) => {
        formulaire.addEventListener('submit', (event) => {
            event.preventDefault();

            const coeur = formulaire.querySelector('.coeur');
            if (coeur.classList.contains('is-actif')) {
                return;
            }

            coeur.classList.add('is-actif');
            fetch(formulaire.action, { method: 'POST', body: new FormData(formulaire), redirect: 'manual' });
        });
    });

    pile.addEventListener('pointerup', lacher);
    pile.addEventListener('pointercancel', lacher);

    document.addEventListener('keydown', (event) => {
        const carte = carteDuDessus();

        if (!carte || document.querySelector('dialog[open]')) {
            return;
        }

        if (event.key === 'ArrowRight') {
            partir(carte, 'suivant');
        } else if (event.key === 'ArrowLeft') {
            partir(carte, 'non');
        }
    });
}
