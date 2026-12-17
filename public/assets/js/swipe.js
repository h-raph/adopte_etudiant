const pile = document.querySelector('[data-pile]');
const choix = document.querySelector('[data-choix]');

if (pile && choix) {
    const champId = choix.querySelector('[name="student_id"]');
    const seuil = 100;
    const attente = 300;
    const seuilMolette = 250;

    let prochainPassage = 0;
    let cumulMolette = 0;
    let finMolette = null;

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

    const grandEcran = window.matchMedia('(min-width: 1024px)');

    const partieQuiBouge = (carte) => grandEcran.matches ? carte.querySelector('.profil__visuel') : carte;

    const partir = (carte, choixFait) => {
        if (Date.now() < prochainPassage) {
            return false;
        }
        prochainPassage = Date.now() + attente;

        const direction = choixFait === 'non' ? -1 : 1;
        const cible = partieQuiBouge(carte);

        carte.classList.add('is-partie');
        cible.style.transition = 'transform .7s cubic-bezier(.4, 0, .2, 1), opacity .7s ease';
        cible.style.transform = `translateX(${direction * 120}vw) rotate(${direction * 20}deg)`;
        cible.style.opacity = '0';

        if (cible !== carte) {
            carte.querySelectorAll('.profil__infos, .profil__actions').forEach((bloc) => {
                bloc.style.transition = 'opacity .3s ease';
                bloc.style.opacity = '0';
            });
        }

        setTimeout(() => carte.remove(), 750);

        envoyer(carte, choixFait);
        majFormulaire();
        return true;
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

        if (!carte || !carte.contains(event.target) || event.target.closest('a, button, form, details')) {
            return;
        }

        if (grandEcran.matches && !event.target.closest('.profil__visuel')) {
            return;
        }

        carteTenue = carte;
        departX = event.clientX;
        ecartX = 0;
        aBouge = false;

        carte.setPointerCapture(event.pointerId);
        partieQuiBouge(carte).style.transition = 'none';
    });

    pile.addEventListener('pointermove', (event) => {
        if (!carteTenue) {
            return;
        }

        ecartX = event.clientX - departX;

        if (Math.abs(ecartX) > 5) {
            aBouge = true;
        }

        partieQuiBouge(carteTenue).style.transform = `translateX(${ecartX}px) rotate(${ecartX / 20}deg)`;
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

        if (Math.abs(ecartX) > seuil && partir(carte, ecartX > 0 ? 'suivant' : 'non')) {
            return;
        }

        const cible = partieQuiBouge(carte);
        cible.style.transition = 'transform .45s cubic-bezier(.2, .9, .3, 1.2)';
        cible.style.transform = '';

        if (!aBouge) {
            carte.classList.toggle('is-ouverte');
        }
    };

    pile.querySelectorAll('[data-favori]').forEach((formulaire) => {
        formulaire.addEventListener('submit', (event) => {
            event.preventDefault();

            const coeur = formulaire.querySelector('button');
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

    document.addEventListener('wheel', (event) => {
        const carte = carteDuDessus();

        if (!grandEcran.matches || !carte || document.querySelector('dialog[open]')) {
            return;
        }

        const delta = event.deltaMode === 1 ? event.deltaY * 40 : event.deltaY;

        if (delta === 0 || Date.now() < prochainPassage || Math.sign(delta) !== Math.sign(cumulMolette || delta)) {
            cumulMolette = 0;
            return;
        }

        cumulMolette += delta;

        clearTimeout(finMolette);
        finMolette = setTimeout(() => {
            cumulMolette = 0;
        }, 250);

        if (Math.abs(cumulMolette) >= seuilMolette) {
            partir(carte, cumulMolette > 0 ? 'suivant' : 'non');
            cumulMolette = 0;
        }
    });
}
