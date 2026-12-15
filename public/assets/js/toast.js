const toast = document.querySelector('[data-toast]');

if (toast) {
    const fermerToast = () => {
        toast.classList.add('is-partie');
        toast.addEventListener('animationend', () => toast.remove(), { once: true });
    };

    const minuteur = setTimeout(fermerToast, 4000);

    toast.querySelector('[data-fermer-toast]').addEventListener('click', () => {
        clearTimeout(minuteur);
        fermerToast();
    });
}
