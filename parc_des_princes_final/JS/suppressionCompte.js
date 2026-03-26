// Déclaration des variables
let boutonSupprimerJS;
let formulaireSuppressionJS;
function setupListeners() {
    // Récupération du bouton et du formulaire par leur identifiant
    boutonSupprimerJS = document.getElementById("idBoutonSupprimer");
    formulaireSuppressionJS = document.getElementById("idFormulaireSuppression");
    // On s'assure que le bouton existe bien sur la page alors on lui ajoute l'evenement "click"
    if (boutonSupprimerJS !== null) {
        boutonSupprimerJS.addEventListener("click", afficherPopupSuppression);
    }
}
/* Appelée au chargement de la page via window.addEventListener("load", setupListeners)*/
window.addEventListener("load", setupListeners);
/**
 * Fonction callback appelée lors du clic sur le bouton supprimer.
 * Elle crée une fenêtre de confirmation de suppression des données pour éviter les "missclicks" sur une fonction importante comme cell-là.
 * Aide de l'IA pour la modification du DOM car j'étais bloqué en lui demandant plusieurs fois d'expliquer pour comprendre, puis je lui ai demandé de tout commenter et je les ai reformulés pour que je les comprennent mieux
 */
function afficherPopupSuppression(event) {
    // Empêcher le formulaire de s'envoyer tout de suite vers PHP
    event.preventDefault();
    // CRÉATION DU DOM : On fabrique une balise <div> vide
    let divPopup = document.createElement("div");
    // On lui donne un ID pour la reconnaître plus tard et une classe pour le style
    divPopup.id = "idPopupSuppression";
    divPopup.className = "popup-suppression";
    // AJOUT DU TEXTE
    let textePopup = document.createElement("p");
    textePopup.textContent = "Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.";
    textePopup.className = "popup-suppression-texte"; 
    // On met le texte dans la div de la popup
    divPopup.appendChild(textePopup);
    // 5. BOUTON ANNULER
    let boutonAnnuler = document.createElement("button");
    boutonAnnuler.textContent = "Annuler";
    // On ajoute une classe spécifique pour la marge, en plus de tes classes globales
    boutonAnnuler.className = "bouton bouton-contour-or popup-bouton-annuler"; 
    // Si on clique sur Annuler, on appelle la fonction pour supprimer la popup du DOM
    boutonAnnuler.addEventListener("click", annulerSuppression);
    divPopup.appendChild(boutonAnnuler);
    // BOUTON CONFIRMER
    let boutonConfirmer = document.createElement("button");
    boutonConfirmer.textContent = "Confirmer la suppression";
    boutonConfirmer.className = "bouton bouton-principal"; // Bouton rouge
    // Si on clique ici, on envoie enfin le formulaire vers supprimer_compte.php
    boutonConfirmer.addEventListener("click", validerSuppression);
    divPopup.appendChild(boutonConfirmer);
    // On ajoute la popup entière dans le <body> de la page
    document.body.appendChild(divPopup);
}
// Fonction callback pour retirer la popup de l'écran (Modification du DOM : suppression)
function annulerSuppression() {
    let divPopup = document.getElementById("idPopupSuppression");
    if (divPopup !== null) {
        document.body.removeChild(divPopup);
    }
}
// Fonction callback pour envoyer réellement le formulaire
function validerSuppression() {
    formulaireSuppressionJS.submit();
}