// Affiche les champs du profil choisi (étudiant ou entreprise).
// Un <fieldset disabled> n'est ni validé par le navigateur ni envoyé au serveur.
const radiosRole = document.querySelectorAll('input[name="role"]');
const groupes = document.querySelectorAll('[data-role]');
const textesRole = document.querySelectorAll('[data-role-texte]');

function afficherRole(role) {
    groupes.forEach((groupe) => {
        const actif = groupe.dataset.role === role;
        groupe.classList.toggle('is-hidden', !actif); // état SMACSS
        groupe.disabled = !actif;
    });

    textesRole.forEach((texte) => {
        texte.classList.toggle('is-hidden', texte.dataset.roleTexte !== role);
    });
}

radiosRole.forEach((radio) => {
    radio.addEventListener('change', () => afficherRole(radio.value));
});

const roleCoche = document.querySelector('input[name="role"]:checked');
if (roleCoche) {
    afficherRole(roleCoche.value);
}
