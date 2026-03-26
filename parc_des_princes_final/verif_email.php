<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_compte'])) {
    header('Location: index.php');
    exit();
}
//Vérification que le formulaire a bien été envoyé en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $nouvel_email = trim($_POST['email']);
    $id_compte = $_SESSION['id_compte'];
    //On vérifie que le format de l'email est valide
    if (filter_var($nouvel_email, FILTER_VALIDATE_EMAIL)) {
        // On se connecte à la BDD
        require_once 'Assets/connexion_bdd.php';
        // On vérifie que cet email n'est pas déjà utilisé par un autre utilisateur
        $check = $pdo->prepare("SELECT id_compte FROM Compte WHERE email = ? AND id_compte != ?");
        $check->execute([$nouvel_email, $id_compte]);
        if ($check->fetch()) {
            // L'email existe déjà ailleurs
            $_SESSION['erreur_compte'] = "Cette adresse email est déjà utilisée par un autre compte.";
        } else {
            //On utilise la requête UPDATE pour modifier la BDD
            $update = $pdo->prepare("UPDATE Compte SET email = ? WHERE id_compte = ?");
            $resultat = $update->execute([$nouvel_email, $id_compte]);
            if ($resultat) {
                $_SESSION['succes_compte'] = "Votre adresse email a été mise à jour avec succès.";
                // On met à jour la variable de session pour afficher l'email ailleurs
                $_SESSION['user'] = $nouvel_email;
            } else {
                $_SESSION['erreur_compte'] = "Une erreur est survenue lors de la mise à jour.";
            }
        }
    } else {
        $_SESSION['erreur_compte'] = "Le format de l'adresse email n'est pas valide.";
    }
}
// Puis on redirige vers la page mon compte pour afficher le résultat
header('Location: mon_compte.php');
exit();
?>