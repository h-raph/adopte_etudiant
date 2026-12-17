const fil = document.querySelector('[data-fil]');
const formulaireChat = document.querySelector('[data-chat-form]');

if (fil) {
    fil.scrollTop = fil.scrollHeight;
}

if (formulaireChat) {
    const champ = formulaireChat.querySelector('textarea');

    const ajusterHauteur = () => {
        champ.style.height = 'auto';
        champ.style.height = Math.min(champ.scrollHeight, 140) + 'px';
    };

    champ.addEventListener('input', ajusterHauteur);

    champ.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();

            if (champ.value.trim() !== '') {
                formulaireChat.requestSubmit();
            }
        }
    });

    champ.focus();
}

const partage = document.querySelector('#partage');
const boutonPartage = document.querySelector('[data-ouvrir-partage]');

if (partage && boutonPartage) {
    boutonPartage.addEventListener('click', () => {
        partage.showModal();
    });

    partage.querySelector('[data-fermer-partage]').addEventListener('click', () => {
        partage.close();
    });

    partage.addEventListener('click', (event) => {
        if (event.target === partage) {
            partage.close();
        }
    });
}

const recherche = document.querySelector('[data-recherche-conversation]');

if (recherche) {
    const lignes = document.querySelectorAll('.messagerie__conversations [data-nom]');
    const aucun = document.querySelector('[data-aucun-resultat]');

    recherche.addEventListener('input', () => {
        const texte = recherche.value.trim().toLowerCase();
        let visibles = 0;

        lignes.forEach((ligne) => {
            const garde = ligne.dataset.nom.includes(texte);
            ligne.hidden = !garde;
            visibles += garde ? 1 : 0;
        });

        aucun.hidden = visibles > 0;
    });
}
