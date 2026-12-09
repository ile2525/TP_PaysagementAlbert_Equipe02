function initialiserAvis() {

    const commentaires = document.querySelectorAll(
        ".carte-avis .avis-commentaire"
    );

    commentaires.forEach((commentaire, index) => {

        if (commentaire.dataset.avisInitialise) {
            return;
        }

        // Marquer le commentaire comme déjà préparé.
        commentaire.dataset.avisInitialise = "true";
        commentaire.classList.add("est-replie"); // Classe CSS

        // - scrollHeight : la hauteur intérieure du contenu
        // - clientHeight : la hauteur intérieure actuellement visible
        if (commentaire.scrollHeight <= commentaire.clientHeight + 1) {
            commentaire.classList.remove("est-replie"); // Afficher normalement le commentaire court
            return;
        }

        // Si le commentaire n'a pas d'identifiant, on lui en crée un
        if (!commentaire.id) {
            let identifiant = `avis-commentaire-${index + 1}`;

            // Vérifier que cet identifiant n'est pas déjà utilisé
            while (document.getElementById(identifiant)) {
                identifiant += "-suite";
            }

            commentaire.id = identifiant;
        }

        // Création du bouton "Lire la suite"
        const bouton = document.createElement("button");
        bouton.type = "button";
        bouton.className = "avis-lire-suite";
        bouton.textContent = "Lire la suite";

        bouton.setAttribute("aria-expanded", "false"); // Indique que le commentaire est initialement replié.
        bouton.setAttribute("aria-controls", commentaire.id); // Associe le bouton à l'identifiant
        commentaire.after(bouton); // Met le bouton dans la page

        // Gestion du clic plié/dépllié
        bouton.addEventListener("click", () => {

            const estOuvert = bouton.getAttribute("aria-expanded") === "true";

            commentaire.classList.toggle("est-replie", estOuvert);
            bouton.setAttribute("aria-expanded", String(!estOuvert)); // Enregistrer le nouvel état, inverse de l'ancien.

            // Definit le texte du bouton à l'état :
            bouton.textContent = estOuvert
                ? "Lire la suite"
                : "Réduire";
        });
    });
}

// ------- Carrousel ------- 
// Crée les commandes accessibles d'une piste : flèches pour les règles, points pour les avis.
function creerNavigationCarrousel(piste, avecPagination) {
    if (piste.dataset.carrouselInitialise) {
        return;
    }

    const diapositives = Array.from(piste.children);

    if (diapositives.length < 2) {
        return;
    }

    piste.dataset.carrouselInitialise = "true";
    piste.tabIndex = 0;
    piste.setAttribute("aria-roledescription", "carrousel");

    // Crée la navigation du carrousel : points ou flèches
    const navigation = document.createElement("div");
    navigation.className = avecPagination
        ? "carrousel-avis-navigation"
        : "regles-or-navigation";
    navigation.setAttribute(
        "aria-label",
        avecPagination ? "Navigation des témoignages" : "Navigation des règles d’or"
    );

    let points = [];

    if (avecPagination) {
        // Crée un point pour chaque diapositive
        points = diapositives.map((diapositive, index) => {
            const point = document.createElement("button");
            point.type = "button";
            point.className = "carrousel-avis-point";
            point.setAttribute("aria-label", `Afficher le témoignage ${index + 1}`);
            diapositive.setAttribute("aria-roledescription", "diapositive");
            diapositive.setAttribute("aria-label", `${index + 1} sur ${diapositives.length}`);
            point.addEventListener("click", () => allerA(index));
            navigation.append(point);
            return point;
        });
    } else {
        // Crée les flèches de navigation pour les règles d'or
        const precedent = document.createElement("button");
        precedent.type = "button";
        precedent.className = "regles-or-precedent";
        precedent.setAttribute("aria-label", "Règle précédente");
        precedent.textContent = "‹";
        precedent.addEventListener("click", () => allerA(indexActif() - 1));

        const suivant = document.createElement("button");
        suivant.type = "button";
        suivant.className = "regles-or-suivant";
        suivant.setAttribute("aria-label", "Règle suivante");
        suivant.textContent = "›";
        suivant.addEventListener("click", () => allerA(indexActif() + 1));

        navigation.append(precedent, suivant);
    }

    piste.after(navigation);

    // Repère la diapositive la plus proche du centre
    function indexActif() {
        const centrePiste = piste.getBoundingClientRect().left + piste.clientWidth / 2;
        let index = 0;
        let distanceMinimale = Infinity;

        diapositives.forEach((diapositive, i) => {
            const rect = diapositive.getBoundingClientRect();
            const distance = Math.abs(rect.left + rect.width / 2 - centrePiste);

            if (distance < distanceMinimale) {
                distanceMinimale = distance;
                index = i;
            }
        });

        return index;
    }

    // Défile vers une diapositive
    function allerA(index) {
        // Après la dernière on revient à la première
        const indexCible = (index + diapositives.length) % diapositives.length;
        const deplacement = diapositives[indexCible].getBoundingClientRect().left
            - piste.getBoundingClientRect().left;

        piste.scrollTo({
            left: piste.scrollLeft + deplacement,
            behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches
                ? "auto"
                : "smooth"
        });
    }

    // Synchronise l'état des points avec la diapositive affichée.
    function actualiserPagination() {
        const index = indexActif();

        points.forEach((point, i) => {
            if (i === index) {
                point.setAttribute("aria-current", "true");
            } else {
                point.removeAttribute("aria-current");
            }
        });
    }

    // MAJ de la pagination
    piste.addEventListener("scroll", () => {
        window.requestAnimationFrame(actualiserPagination);
    }, { passive: true });

    // Navigation avec clavier
    piste.addEventListener("keydown", (event) => {
        if (event.target !== piste) {
            return;
        }

        if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
            event.preventDefault();
            allerA(indexActif() + (event.key === "ArrowRight" ? 1 : -1));
        }
    });

    actualiserPagination();
}

// Ajoute les contrôles des carrousels sur tablette et téléphone.
function initialiserCarrousels() {
    const initialiserSurPetitEcran = () => {
        if (!window.matchMedia("(max-width: 1024px)").matches) {
            return;
        }

        // Règles d'or
        const regles = document.querySelector(".regles-or");
        const pisteRegles = regles && regles.querySelector(".regles-or-piste");

        if (regles && pisteRegles) {
            creerNavigationCarrousel(pisteRegles, false);
        }

        // Témoignages
        const temoignages = document.querySelector(".carrousel-avis");
        const pisteTemoignages = temoignages
            && temoignages.querySelector(".carrousel-avis-piste");

        if (temoignages && pisteTemoignages) {
            creerNavigationCarrousel(pisteTemoignages, true);
        }
    };

    initialiserSurPetitEcran();
    window.addEventListener("resize", initialiserSurPetitEcran, { passive: true });
}

// Regroupe l'initialisation des avis et des carrousels de l'accueil.
function initialiserComportements() {
    initialiserAvis();
    initialiserCarrousels();
}

if (document.readyState === "complete") {
    initialiserComportements();
} else {
    window.addEventListener("load", initialiserComportements, { once: true });
}