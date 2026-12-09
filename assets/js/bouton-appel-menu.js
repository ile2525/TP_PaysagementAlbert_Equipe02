// Déplace le bouton "Appeler" dans le panneau du menu mobile quand il s'ouvre et le remet à sa place d'origine quand il se ferme
function initialiserBoutonAppelMenu() {
    document.querySelectorAll(".wp-block-navigation").forEach((menu) => {
        // On récupère le bouton juste après le menu
        const bouton = menu.nextElementSibling;

        // Si ce n'est pas le bon bouton, on passe au menu suivant
        if (!bouton || !bouton.classList.contains("btn-header-tel")) {
            return;
        }

        // On mémorise la position d'origine et les parents du bouton
        const parentInitial = bouton.parentElement;
        const prochainNoeud = bouton.nextSibling;

        // Observateur qui réagit aux changements du menu
        const observer = new MutationObserver(() => {
            // Quand le menu est ouvert
            const panneau = menu.querySelector(
                ".wp-block-navigation__responsive-container.is-menu-open"
            );
            // On récupère le contenu du panneau pour y placer le bouton
            const contenu = panneau
                ? panneau.querySelector( // ? = if/else
                    ".wp-block-navigation__responsive-container-content"
                )
                : null;

            if (contenu && bouton.parentElement !== contenu) {
                // Menu ouvert on déplace le bouton dans le panneau
                contenu.appendChild(bouton);
            } else if (!panneau && bouton.parentElement !== parentInitial) {
                // Menu fermé on remet le bouton à sa place d'origine
                parentInitial.insertBefore(bouton, prochainNoeud);
            }
        });

        // On surveille uniquement les changements de classes
        observer.observe(menu, {
            attributes: true,
            attributeFilter: ["class"],
            subtree: true
        });
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initialiserBoutonAppelMenu);
} else {
    initialiserBoutonAppelMenu();
}