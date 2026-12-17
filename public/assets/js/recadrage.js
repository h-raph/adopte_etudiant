const formImage = document.querySelector('[data-form-image]');
const fenetre = document.querySelector('[data-recadrage]');

if (formImage && fenetre) {
    const champ = formImage.querySelector('input[type="file"]');
    const champType = formImage.querySelector('input[name="type"]');
    const scene = fenetre.querySelector('[data-scene]');
    const cadre = fenetre.querySelector('[data-cadre]');
    const image = fenetre.querySelector('[data-image]');
    const zoom = fenetre.querySelector('[data-zoom]');
    const titre = fenetre.querySelector('[data-titre]');
    const valider = fenetre.querySelector('[data-valider]');

    const formats = {
        photo: { ratio: 1, largeur: 720, rond: true, titre: 'Recadrer votre photo' },
        banniere: { ratio: 19 / 7, largeur: 1920, rond: false, titre: 'Recadrer votre bannière' },
    };

    let format = formats.photo;
    let cadreX = 0;
    let cadreY = 0;
    let cadreLargeur = 0;
    let cadreHauteur = 0;
    let echelleMin = 1;
    let echelle = 1;
    let x = 0;
    let y = 0;
    let glisse = null;

    const appliquer = () => {
        const largeur = image.naturalWidth * echelle;
        const hauteur = image.naturalHeight * echelle;

        x = Math.min(cadreX, Math.max(cadreX + cadreLargeur - largeur, x));
        y = Math.min(cadreY, Math.max(cadreY + cadreHauteur - hauteur, y));

        image.style.width = `${largeur}px`;
        image.style.height = `${hauteur}px`;
        image.style.transform = `translate(${x}px, ${y}px)`;
    };

    const preparer = () => {
        const largeurScene = scene.clientWidth;
        const hauteurScene = scene.clientHeight;

        cadreLargeur = Math.min(largeurScene * 0.9, hauteurScene * 0.9 * format.ratio);
        cadreHauteur = cadreLargeur / format.ratio;
        cadreX = (largeurScene - cadreLargeur) / 2;
        cadreY = (hauteurScene - cadreHauteur) / 2;

        cadre.style.width = `${cadreLargeur}px`;
        cadre.style.height = `${cadreHauteur}px`;

        echelleMin = Math.max(cadreLargeur / image.naturalWidth, cadreHauteur / image.naturalHeight);
        echelle = echelleMin * Number(zoom.value);
        x = (largeurScene - image.naturalWidth * echelle) / 2;
        y = (hauteurScene - image.naturalHeight * echelle) / 2;
        appliquer();
    };

    const zoomer = (valeur) => {
        const nouvelle = echelleMin * valeur;
        const centreX = cadreX + cadreLargeur / 2;
        const centreY = cadreY + cadreHauteur / 2;

        x = centreX - ((centreX - x) / echelle) * nouvelle;
        y = centreY - ((centreY - y) / echelle) * nouvelle;
        echelle = nouvelle;
        appliquer();
    };

    const fermer = () => {
        fenetre.close();
        URL.revokeObjectURL(image.src);
        champ.value = '';
    };

    document.querySelectorAll('[data-changer-image]').forEach((bouton) => {
        bouton.addEventListener('click', () => {
            champType.value = bouton.dataset.changerImage;
            champ.value = '';
            champ.click();
        });
    });

    champ.addEventListener('change', () => {
        const fichier = champ.files[0];

        if (!fichier) {
            return;
        }

        format = formats[champType.value];
        titre.textContent = format.titre;
        fenetre.classList.toggle('is-rond', format.rond);
        fenetre.classList.toggle('is-banniere', !format.rond);
        zoom.value = 1;
        valider.disabled = false;

        image.onload = () => {
            fenetre.showModal();
            preparer();
        };
        image.src = URL.createObjectURL(fichier);
    });

    zoom.addEventListener('input', () => zoomer(Number(zoom.value)));

    scene.addEventListener('wheel', (evenement) => {
        evenement.preventDefault();
        zoom.value = Math.min(4, Math.max(1, Number(zoom.value) - evenement.deltaY * 0.002));
        zoomer(Number(zoom.value));
    }, { passive: false });

    scene.addEventListener('pointerdown', (evenement) => {
        scene.setPointerCapture(evenement.pointerId);
        glisse = { x: evenement.clientX - x, y: evenement.clientY - y };
        scene.classList.add('is-glisse');
    });

    scene.addEventListener('pointermove', (evenement) => {
        if (glisse === null) {
            return;
        }
        x = evenement.clientX - glisse.x;
        y = evenement.clientY - glisse.y;
        appliquer();
    });

    const lacher = () => {
        glisse = null;
        scene.classList.remove('is-glisse');
    };

    scene.addEventListener('pointerup', lacher);
    scene.addEventListener('pointercancel', lacher);

    window.addEventListener('resize', () => {
        if (fenetre.open) {
            preparer();
        }
    });

    fenetre.querySelector('[data-annuler]').addEventListener('click', fermer);
    fenetre.addEventListener('cancel', () => URL.revokeObjectURL(image.src));

    valider.addEventListener('click', () => {
        const source = {
            x: (cadreX - x) / echelle,
            y: (cadreY - y) / echelle,
            largeur: cadreLargeur / echelle,
            hauteur: cadreHauteur / echelle,
        };
        const largeur = Math.round(Math.min(format.largeur, source.largeur));
        const canvas = document.createElement('canvas');

        canvas.width = largeur;
        canvas.height = Math.round(largeur / format.ratio);
        canvas.getContext('2d').drawImage(image, source.x, source.y, source.largeur, source.hauteur, 0, 0, canvas.width, canvas.height);

        valider.disabled = true;
        canvas.toBlob((blob) => {
            const extension = blob.type === 'image/webp' ? 'webp' : 'png';
            const transfert = new DataTransfer();

            transfert.items.add(new File([blob], `image.${extension}`, { type: blob.type }));
            champ.files = transfert.files;
            formImage.submit();
        }, 'image/webp', 0.92);
    });
}
