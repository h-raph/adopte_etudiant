// ---------- Profil public sur mobile : « En savoir plus » ----------
const boutonPlus = document.querySelector('[data-voir-plus]');
const blocPlus = document.querySelector('#fiche-plus');

if (boutonPlus && blocPlus) {
    boutonPlus.addEventListener('click', () => {
        blocPlus.hidden = !blocPlus.hidden;
        boutonPlus.setAttribute('aria-expanded', String(!blocPlus.hidden));
        boutonPlus.textContent = blocPlus.hidden ? 'En savoir plus' : 'Voir moins';
    });
}

// ---------- Mon profil : chaque bloc se modifie sur place ----------
const formulaires = document.querySelectorAll('[data-form]');

// getAttribute : « formulaire.id » renverrait le champ caché name="id" des expériences
const boutonDe = (formulaire) => document.querySelector(`[data-ouvrir="${formulaire.getAttribute('id')}"]`);

// Affiche le formulaire à la place du texte du même bloc (ou l'inverse)
const basculer = (formulaire, ouvert) => {
    const bloc = formulaire.closest('[data-bloc]');

    formulaire.hidden = !ouvert;
    bloc.classList.toggle('is-edition', ouvert);
    boutonDe(formulaire).hidden = ouvert;
    bloc.querySelectorAll(':scope > [data-affichage]').forEach((element) => {
        element.hidden = ouvert;
    });
};

const ouvrir = (formulaire) => {
    // Un seul formulaire à la fois : en enregistrer un ne doit pas faire perdre l'autre
    formulaires.forEach((autre) => {
        if (autre !== formulaire && !autre.hidden) {
            basculer(autre, false);
        }
    });

    basculer(formulaire, true);
};

document.querySelectorAll('[data-ouvrir]').forEach((bouton) => {
    bouton.addEventListener('click', () => {
        const formulaire = document.getElementById(bouton.dataset.ouvrir);

        ouvrir(formulaire);
        formulaire.querySelector('input:not([type="hidden"]), textarea').focus();
    });
});

formulaires.forEach((formulaire) => {
    formulaire.querySelector('[data-fermer]').addEventListener('click', () => {
        formulaire.reset();
        majFin(formulaire);
        basculer(formulaire, false);
        boutonDe(formulaire).focus();
    });
});

// « J'y travaille toujours » : pas de date de fin à remplir
function majFin(formulaire) {
    const enCours = formulaire.querySelector('[data-en-cours]');

    if (enCours) {
        const fin = formulaire.querySelector('[data-fin]');
        fin.hidden = enCours.checked;
        fin.querySelectorAll('input, select').forEach((champ) => {
            champ.disabled = enCours.checked;
        });
    }
}

document.querySelectorAll('[data-en-cours]').forEach((enCours) => {
    majFin(enCours.form);
    enCours.addEventListener('change', () => majFin(enCours.form));
});

// Fichier trop lourd : on prévient avant l'envoi (le serveur vérifie aussi)
document.querySelectorAll('[data-fichier]').forEach((champ) => {
    champ.addEventListener('change', () => {
        const tropLourd = champ.files[0] && champ.files[0].size > 5 * 1024 * 1024;
        champ.setCustomValidity(tropLourd ? 'Le fichier ne doit pas dépasser 5 Mo.' : '');
        champ.reportValidity();
    });
});

// Photo et bannière : envoyées dès que l'image est choisie
document.querySelectorAll('[data-envoi-auto]').forEach((champ) => {
    champ.addEventListener('change', () => {
        if (champ.files[0] && champ.checkValidity()) {
            champ.form.requestSubmit();
        }
    });
});

document.querySelectorAll('[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', (event) => {
        if (!window.confirm(formulaire.dataset.confirmer)) {
            event.preventDefault();
        }
    });
});

// ---------- Après un enregistrement, on reste au même endroit de la page ----------
const CLE_POSITION = 'profil-position';

document.querySelectorAll('.fiche form').forEach((formulaire) => {
    formulaire.addEventListener('submit', (event) => {
        if (!event.defaultPrevented) {
            sessionStorage.setItem(CLE_POSITION, String(window.scrollY));
        }
    });
});

const position = sessionStorage.getItem(CLE_POSITION);
sessionStorage.removeItem(CLE_POSITION);

// Le serveur a trouvé une erreur : il renvoie le formulaire ouvert, on va dessus
const enErreur = document.querySelector('[data-form]:not([hidden])');

if (enErreur) {
    ouvrir(enErreur);
    enErreur.scrollIntoView({ block: 'start' });
} else if (position !== null) {
    window.scrollTo(0, Number(position));
}

document.querySelectorAll('[data-envoi-auto]').forEach((champ) => {
    champ.addEventListener('change', () => champ.form.requestSubmit());
});

const boutonCompetences = document.querySelector('[data-voir-competences]');

if (boutonCompetences) {
    const liste = document.getElementById(boutonCompetences.getAttribute('aria-controls'));
    const texteFerme = boutonCompetences.textContent;

    boutonCompetences.addEventListener('click', () => {
        const ouverte = liste.classList.toggle('is-ouverte');
        boutonCompetences.setAttribute('aria-expanded', String(ouverte));
        boutonCompetences.textContent = ouverte ? 'Voir moins' : texteFerme;
        liste.scrollTop = 0;
    });
}
