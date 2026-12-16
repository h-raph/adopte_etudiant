const etapes = document.querySelector('[data-etapes]');

if (etapes) {
    const points = [...etapes.children];
    const courante = points.findIndex((point) => point.matches('.quiz__etape--courante, .quiz__etape--bonus'));
    const rose = '#e02a88';
    const gris = '#dcdcdc';

    const placer = () => {
        etapes.classList.remove('is-placee');

        const taille = points[0].offsetWidth;
        const pas = (etapes.clientWidth - taille) / 4;
        const ecart = taille * 2;
        const marge = taille / 2;
        const gauche = etapes.getBoundingClientRect().left;
        const largeur = document.documentElement.clientWidth;

        let x = gauche;
        let ligne = 0;

        points.forEach((point, index) => {
            const atteint = index <= courante;
            point.style.removeProperty('--fin');

            if (index > 0) {
                x += pas;
            }

            if (index > 0 && x + taille > largeur - marge) {
                const precedent = points[index - 1];
                precedent.style.setProperty('--fin', (largeur - (x - pas) - taille) + 'px');
                precedent.style.setProperty('--couleur-fin', atteint ? rose : gris);

                x = Math.max(marge, x - largeur);
                ligne++;
                point.style.setProperty('--trait', x + 'px');
            } else {
                point.style.setProperty('--trait', index > 0 ? (pas - taille) + 'px' : '0px');
            }

            point.style.setProperty('--couleur-trait', atteint ? rose : gris);
            point.style.setProperty('--x', (x - gauche) + 'px');
            point.style.setProperty('--y', (ligne * ecart) + 'px');
        });

        etapes.style.setProperty('--hauteur', (taille + ligne * ecart) + 'px');
        etapes.classList.add('is-placee');
    };

    placer();
    window.addEventListener('resize', placer);
}
