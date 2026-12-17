const formats = {
    prenom: (texte) => texte.toLowerCase().replace(/(^|[\s-])(\p{L})/gu, (tout, avant, lettre) => avant + lettre.toUpperCase()),
    nom: (texte) => texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/æ/gi, 'AE').replace(/œ/gi, 'OE').toUpperCase(),
};

document.querySelectorAll('[data-format]').forEach((champ) => {
    if (champ.dataset.formatPret) {
        return;
    }
    champ.dataset.formatPret = 'oui';

    champ.addEventListener('input', () => {
        const position = champ.selectionStart;
        const longueur = champ.value.length;
        champ.value = formats[champ.dataset.format](champ.value);
        const nouvellePosition = Math.max(0, position + champ.value.length - longueur);
        champ.setSelectionRange(nouvellePosition, nouvellePosition);
    });
});
