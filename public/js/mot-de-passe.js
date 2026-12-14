// Case « Afficher le mot de passe » : bascule tous les champs mot de passe du formulaire
const caseAfficher = document.getElementById('afficher-mdp');

if (caseAfficher) {
    const champs = caseAfficher.closest('form').querySelectorAll('input[type="password"]');

    caseAfficher.addEventListener('change', () => {
        champs.forEach((champ) => {
            champ.type = caseAfficher.checked ? 'text' : 'password';
        });
    });
}
