const champCodePostal = document.querySelector('[data-code-postal]');

if (champCodePostal) {
    const villeProche = champCodePostal.closest('.form-field').querySelector('[data-ville-proche]');
    const villeDeDepart = villeProche.textContent;

    champCodePostal.addEventListener('input', async () => {
        const codePostal = champCodePostal.value.trim();

        if (!/^\d{5}$/.test(codePostal)) {
            villeProche.textContent = codePostal === '' ? villeDeDepart : '';
            return;
        }

        villeProche.textContent = '(recherche…)';
        const reponse = await fetch('?url=ville-proche&cp=' + codePostal);
        const ville = await reponse.text();
        villeProche.textContent = ville !== '' ? '(' + ville + ')' : '(introuvable)';
    });
}
