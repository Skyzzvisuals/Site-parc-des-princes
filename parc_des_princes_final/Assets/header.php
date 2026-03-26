<?php
// On démarre la session uniquement si elle n'existe pas déjà
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// ── Traitement du formulaire de connexion ────────────────────────────────────
// On vérifie si le formulaire de connexion a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action_form'] ?? '') === 'connexion') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    // On vérifie que les champs ne sont pas vides
    if (!empty($email) && !empty($mdp)) {
        // On inclut la connexion à la BDD pour pouvoir vérifier les identifiants
        require_once __DIR__ . '/connexion_bdd.php';
        // On cherche le compte correspondant à l'email dans la BDD
        $stmt = $pdo->prepare("SELECT id_compte, nom, prenom, email, mdp FROM Compte WHERE email = ?");
        $stmt->execute([$email]);
        $compte = $stmt->fetch();
        // On vérifie que le compte existe et que le mot de passe correspond (SHA1 comme à l'inscription)
        if ($compte && $compte['mdp'] === sha1($mdp)) {
            // Connexion réussie : on stocke les infos dans la session
            $_SESSION['user'] = $compte['email'];
            $_SESSION['id_compte'] = $compte['id_compte'];
            $_SESSION['prenom'] = $compte['prenom'];
        } else {
            // Identifiants incorrects : on mémorise l'erreur pour la réafficher dans la popup
            $_SESSION['erreur_popup'] = 'Email ou mot de passe incorrect.';
            $_SESSION['onglet_actif'] = 'connexion';
        }
    }
    // On redirige vers la page courante pour éviter la renvoit du formulaire au rechargement
    $pageCourante = basename($_SERVER['PHP_SELF']);
    header('Location: ' . $pageCourante);
    exit();
}
// ── Traitement du formulaire d'inscription ───────────────────────────────────
// On vérifie si le formulaire d'inscription a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action_form'] ?? '') == 'inscription') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    // On vérifie que tous les champs sont remplis et que l'email est valide
    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($mdp) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // On inclut la connexion à la BDD pour insérer le nouveau compte
        require_once __DIR__ . '/connexion_bdd.php';
        // On vérifie que l'email n'est pas déjà utilisé
        $check = $pdo->prepare("SELECT id_compte FROM Compte WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            // Email déjà utilisé : on mémorise l'erreur
            $_SESSION['erreur_popup'] = 'Un compte existe déjà avec cette adresse email.';
            $_SESSION['onglet_actif'] = 'inscription';
        } else {
            // On insère le nouveau compte avec le mot de passe chiffré en SHA1
            $insert = $pdo->prepare("INSERT INTO Compte (nom, prenom, email, mdp) VALUES (?, ?, ?, ?)");
            $insert->execute([$nom, $prenom, $email, sha1($mdp)]);
            // Inscription réussie : on connecte directement l'utilisateur
            $_SESSION['user'] = $email;
            $_SESSION['id_compte'] = $pdo->lastInsertId();
            $_SESSION['prenom'] = $prenom;
        }
    } else {
        // Champs manquants ou email invalide
        $_SESSION['erreur_popup'] = 'Veuillez remplir tous les champs correctement.';
        $_SESSION['onglet_actif'] = 'inscription';
    }
    // On redirige vers la page courante pour éviter la re-soumission du formulaire au rechargement
    $pageCourante = basename($_SERVER['PHP_SELF']);
    header('Location: ' . $pageCourante);
    exit();
}
// On récupère l'éventuelle erreur et l'onglet actif stockés en session pour les afficher dans la popup
$erreurPopup = $_SESSION['erreur_popup'] ?? '';
$ongletActif = $_SESSION['onglet_actif'] ?? 'connexion';
// On efface ces valeurs de la session après les avoir lues
unset($_SESSION['erreur_popup'], $_SESSION['onglet_actif']);
// On détecte la page courante pour mettre en surbrillance le bon lien dans la navbar
// index.php → onglet Accueil actif
// reservation.php, stadium_tour.php, b2b.php → onglet Réservation actif
$fichierCourant = basename($_SERVER['PHP_SELF']);
$navAccueilActif = ($fichierCourant === 'index.php') ? 'actif' : '';
$navReservationActif = in_array($fichierCourant, ['reservation.php', 'stadium_tour.php', 'b2b.php']) ? 'actif' : '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parc des Princes</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="images/Favicon" href="img/Favicon.png" />
    <script src="JS/popupConnexion.js" defer></script>
    <script src="JS/suppressionCompte.js" defer></script>
    <script src="JS/animationOffres.js" defer></script>
</head>

<body>
    <script>
        var estConnecteJS = <?= isset($_SESSION['user']) ? 'true' : 'false' ?>; 
    </script>
    <nav class="navbar">
        <div class="navbar-contenu">
            <a href="index.php" class="navbar-logo">Parc des Princes</a>
            <ul class="navbar-liens">
                <li>
                    <a href="index.php" class="<?= $navAccueilActif ?>">Accueil</a>
                </li>
                <li>
                    <a href="reservation.php" class="<?= $navReservationActif ?>">Réservation</a>
                </li>
            </ul>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="mon_compte.php"><button class="bouton-nav">Mon compte</button></a>
            <?php else: ?>
                <button class="bouton-nav" id="navConnectBtn">Se connecter</button>
            <?php endif; ?>
        </div>
    </nav>
    <div id="PopUpOuverte" class="popup-overlay <?= $erreurPopup ? 'popup-overlay-active' : '' ?>">
        <div class="popup-modal">
            <button id="PopUpFermer" class="popup-fermer">&#x2715;</button>
            <div class="popup-entete">
                <div class="popup-titre">Parc des Princes</div>
                <p class="popup-sous-titre">Connexion requise pour réserver.</p>
            </div>
            <?php if ($erreurPopup): ?>
                <div class="popup-erreur"><?= htmlspecialchars($erreurPopup) ?></div>
            <?php endif; ?>
            <div class="popup-onglets">
                <button id="ongletConnexion"
                    class="popup-onglet <?= $ongletActif === 'connexion' ? 'popup-onglet-actif' : '' ?>">Connexion</button>
                <button id="ongletInscription"
                    class="popup-onglet <?= $ongletActif === 'inscription' ? 'popup-onglet-actif' : '' ?>">Inscription</button>
            </div>
            <form class="popup-form-connexion" action="" method="POST">
                <input type="hidden" name="action_form" value="connexion">
                <div class="popup-champ">
                    <label class="popup-label">Adresse email</label>
                    <input class="popup-input" type="email" name="email" required>
                </div>
                <div class="popup-champ">
                    <label class="popup-label">Mot de passe</label>
                    <input class="popup-input" type="password" name="mdp" required>
                </div>
                <button type="submit" class="popup-bouton-submit">Connexion</button>
            </form>
            <form class="popup-form-inscription" action="" method="POST">
                <input type="hidden" name="action_form" value="inscription">
                <div class="popup-champ">
                    <label class="popup-label">Nom</label>
                    <input class="popup-input" type="text" name="nom" required>
                </div>
                <div class="popup-champ">
                    <label class="popup-label">Prénom</label>
                    <input class="popup-input" type="text" name="prenom" required>
                </div>
                <div class="popup-champ">
                    <label class="popup-label">Adresse email</label>
                    <input class="popup-input" type="email" name="email" required>
                </div>
                <div class="popup-champ">
                    <label class="popup-label">Mot de passe</label>
                    <input class="popup-input" type="password" name="mdp" required>
                </div>
                <button type="submit" class="popup-bouton-submit">Inscription</button>
            </form>
        </div>
    </div>