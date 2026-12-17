const boutonTheme = document.querySelector('[data-theme-bouton]');

if (boutonTheme) {
    const texteTheme = boutonTheme.querySelector('[data-theme-texte]');

    boutonTheme.addEventListener('click', () => {
        const nouveau = document.documentElement.dataset.theme === 'clair' ? 'sombre' : 'clair';

        document.documentElement.dataset.theme = nouveau;
        document.cookie = 'theme=' + nouveau + '; path=/; max-age=31536000; SameSite=Lax';
        texteTheme.textContent = nouveau === 'clair' ? 'PÉPITE theme' : 'Classic theme';
    });
}
