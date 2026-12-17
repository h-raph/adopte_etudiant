const defilement = sessionStorage.getItem('defilementGalerie');

if (defilement !== null) {
    sessionStorage.removeItem('defilementGalerie');
    window.scrollTo({ top: Number(defilement), behavior: 'instant' });
}

document.querySelectorAll('.grille__dislike').forEach((formulaire) => {
    formulaire.addEventListener('submit', (event) => {
        event.preventDefault();
        formulaire.closest('.grille__case').classList.add('is-partie');
        sessionStorage.setItem('defilementGalerie', String(window.scrollY));
        setTimeout(() => formulaire.submit(), 350);
    });
});
