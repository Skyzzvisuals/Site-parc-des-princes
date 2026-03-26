// ── Déclaration des variables globales ──────────────────────────────────────
//Je n'avais pas prévu d'avoir autant d'id quand j'avais eu l'idée de faire cette interaction mais pour qu'elle rende comme je l'avais imaginé je me suis aidé de l'IA pour voir combien j'allais devoir en faire en plus des 2 premiers auxquels j'avais pensé puis j'ai repris le code moi même 
let popupOuverteJS;
// Pour pouvoir fermer la PopUp
let popupFermerJS;
// Pour switcher au sein de la PopUp entre connexion/inscription
let ongletConnexionJS;
let ongletInscriptionJS;
// // Pour afficher le bon formulaire
let formulaireConnexionJS;
let formulaireInscriptionJS;
// Pour afficher la PopUp quand on cliqye sur le bouton de la nav
let boutonNavConnexionJS;
// Pour afficher la PopUp quand l'utilisateur clique sur un des 2 boutons dans la page réservation.php
let liensReservationJS;
//Fonctions CallBack
/*Fonction qui permet l'ouverture de la PopUp*/
function ouvrirPopup() {
    // Modification du style : rend la popup visible
    popupOuverteJS.style.display = 'flex';
    // On affiche le formulaire connexion par défaut à l'ouverture
    afficherConnexion();
}
function fermerPopup() {
    // Modification du style : masque la popup
    popupOuverteJS.style.display = 'none';
}
/*Affiche le formulaire de connexion*/
function afficherConnexion() {
    // Modification du style : affichage du formulaire connexion, masquage du formulaire inscription
    formulaireConnexionJS.style.display = 'block';
    formulaireInscriptionJS.style.display = 'none';
    // Modification du style via classList : onglet actif
    ongletConnexionJS.classList.add('popup-onglet-actif');
    ongletInscriptionJS.classList.remove('popup-onglet-actif');
}
/*Affiche le formulaire d'inscription*/
function afficherInscription() {
    // Modification du style : affichage du formulaire inscription, masquage du formulaire connexion
    formulaireConnexionJS.style.display = 'none';
    formulaireInscriptionJS.style.display = 'block';
    // Modification du style via classList : onglet actif
    ongletInscriptionJS.classList.add('popup-onglet-actif');
    ongletConnexionJS.classList.remove('popup-onglet-actif');
}
/*Permet d'afficher la PopUp quand l'utilisateur qui n'est pas connecté cique sur les boutons qui redirige vers stadium_tour.php ou b2b.php*/
function intercepterReservation(evenement) {
    // La variable estConnecteJS est injectée par PHP dans header.php
    if (!estConnecteJS) {
        // On empêche la navigation vers la page de réservation
        evenement.preventDefault();
        // On ouvre la popup de connexion
        ouvrirPopup();
    }
}
// ── Fonction setupListeners ──────────────────────────────────────────────────
 /* setupListeners : initialise toutes les variables globales et réalise les abonnements*/
function setupListeners() {
     // Récupération des éléments par identifiant
    popupOuverteJS = document.getElementById('PopUpOuverte');
    popupFermerJS = document.getElementById('PopUpFermer');
    ongletConnexionJS = document.getElementById('ongletConnexion');
    ongletInscriptionJS = document.getElementById('ongletInscription');
    // Récupération des formulaires par classe
    formulaireConnexionJS = document.querySelector('.popup-form-connexion');
    formulaireInscriptionJS = document.querySelector('.popup-form-inscription');
    // Récupération du bouton "Se connecter" de la navbar par identifiant
    boutonNavConnexionJS = document.getElementById('navConnectBtn');
        // Abonnement du bouton "Se connecter" dans la navbar
    if (boutonNavConnexionJS) {
        boutonNavConnexionJS.addEventListener('click', ouvrirPopup);
    }
    // Abonnement du bouton de fermeture (PopUpFermer)
    if (popupFermerJS) {
        popupFermerJS.addEventListener('click', fermerPopup);
    }
    // Abonnement des onglets
    if (ongletConnexionJS) {
        ongletConnexionJS.addEventListener('click', afficherConnexion);
    }
    if (ongletInscriptionJS) {
        ongletInscriptionJS.addEventListener('click', afficherInscription);
    }
    // Récupération de tous les liens de réservation par classe
    liensReservationJS = document.querySelectorAll('.lien-reservation');
    // Abonnement de chaque lien de réservation
    liensReservationJS.forEach(function(lien) {
        lien.addEventListener('click', intercepterReservation);
    });
}
 /* Appelée au chargement de la page via window.addEventListener("load", setupListeners)*/
window.addEventListener("load", setupListeners);