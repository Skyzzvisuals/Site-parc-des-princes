<?php
// 1. Démarrage de la session et sécurité
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Si l'utilisateur n'est pas connecté, on le renvoie à l'accueil
if (!isset($_SESSION['id_compte'])) {
    header('Location: index.php');
    exit();
}
// On vérifie que la requête vient bien du clic sur le bouton "Supprimer"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    $id_compte = $_SESSION['id_compte'];
    // On se connecte à la BDD
    require_once 'Assets/connexion_bdd.php';
    // On cherche tous les événements liés au compte dans Reserver, et on les efface de la table Evenement
    $deleteEv = $pdo->prepare("DELETE FROM Evenement WHERE id_evenement IN (SELECT id_evenement FROM Reserver WHERE id_compte = ?)");
    $deleteEv->execute([$id_compte]);
    // On supprime l'historique des réservations
    $deleteResa = $pdo->prepare("DELETE FROM Reserver WHERE id_compte = ?");
    $deleteResa->execute([$id_compte]);
    // On supprime le compte utilisateur
    $deleteCompte = $pdo->prepare("DELETE FROM Compte WHERE id_compte = ?");
    $deleteCompte->execute([$id_compte]);
    // On déconnecte l'utilisateur
    session_unset();
    session_destroy();
    // Redirection vers la page d'accueil
    header('Location: index.php');
    exit();
} else {
    header('Location: mon_compte.php');
    exit();
}
?>