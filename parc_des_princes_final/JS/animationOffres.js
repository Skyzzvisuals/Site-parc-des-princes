// Déclaration de la variable globale pour avoir la liste des offres
let listeCartesOffresJS;
function setupListeners() {
    listeCartesOffresJS = document.getElementsByClassName("carte-choix-offre");
    // On parcourt chaque carte trouvée sur la page
    for (let i = 0; i < listeCartesOffresJS.length; i++) {
        // Cacher la description par défaut
        let description = listeCartesOffresJS[i].querySelector(".carte-desc-offre");
        if (description !== null) { 
            description.style.display = "none"; //Pour cacher la description
        }
        // Abonnement au hover de la souris
        listeCartesOffresJS[i].addEventListener("mouseenter", agrandirOffre); 
        listeCartesOffresJS[i].addEventListener("mouseleave", reduireOffre);
    }
}
window.addEventListener("load", setupListeners);
// Fonction callback pour afficher le texte et agrandir la carte au hover
function agrandirOffre(event) {
    // currentTarget permet de cibler précisément la carte qui a déclenché l'événement (trouvé sur Internet)
    let carteSurvolee = event.currentTarget;
    let description = carteSurvolee.querySelector(".carte-desc-offre"); //Pour trouver le bon texte descriptif de la carte
    if (description !== null) {
        description.style.display = "block"; // Affiche le texte descriptif
        carteSurvolee.style.transform = "scale(1.02)"; // Agrandit légèrement la div pour laisser la place au texte descriptif
        carteSurvolee.style.transition = "transform 0.3s ease"; // Rend l'animation plus fluide
    }
}
// Fonction callback pour cacher le texte et réduire la carte à la fin du hover
function reduireOffre(event) {
    let carteSurvolee = event.currentTarget;
    let description = carteSurvolee.querySelector(".carte-desc-offre");
    if (description !== null) {
        description.style.display = "none"; // Cache le texte descriptif
        carteSurvolee.style.transform = "scale(1)"; // Remet la div à sa taille normale
    }
}