<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// On vérifie que l'utilisateur est connecté, sinon on le redirige
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
// On inclut la connexion à la BDD pour récupérer les données du compte
require_once 'Assets/connexion_bdd.php';
// Requête pour récupérer les infos du compte connecté
// On utilise $_SESSION['id_compte'] pour identifier l'utilisateur
$stmt = $pdo->prepare("SELECT id_compte, nom, prenom, email FROM Compte WHERE id_compte = ?");
$stmt->execute([$_SESSION['id_compte']]);
$compte = $stmt->fetch();
// Si le compte n'existe plus en BDD, on déconnecte et on redirige
if (!$compte) {
    session_destroy();
    header('Location: index.php');
    exit();
}
// Requête pour récupérer les réservations de l'utilisateur
// Jointure entre Reserver et Evenement pour avoir le nom et la date (aide IA)
$stmtResa = $pdo->prepare("
    SELECT e.nom, e.date, e.heure
    FROM Reserver r
    JOIN Evenement e ON r.id_evenement = e.id_evenement
    WHERE r.id_compte = ?
    ORDER BY e.date DESC
");
$stmtResa->execute([$_SESSION['id_compte']]);
$reservations = $stmtResa->fetchAll();
include 'Assets/header.php';
?>
<div class="compte-page">
    <div class="contenant">
        <div class="compte-entete">
            <h1 class="compte-titre">Bonjour, <span class="or"><?= htmlspecialchars($compte['prenom']) ?></span></h1>
            <p class="compte-sous-titre">Voici vos réservations actuelles et vos informations de compte.</p>
        </div>
        <div class="compte-section">
            <div class="section-titre-or">Mes réservations</div>
            <?php if (!empty($reservations)): ?>
                <div class="liste-reservations">
                    <?php foreach ($reservations as $resa): ?>
                        <div class="carte-reservation">
                            <div class="reservation-nom"><?= htmlspecialchars($resa['nom']) ?></div>
                            <div class="reservation-date"><?= date('d/m/Y', strtotime($resa['date'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="compte-vide">Vous n'avez pas encore de réservations. <a href="reservation.php"
                        class="compte-lien-or">Réserver maintenant →</a></p>
            <?php endif; ?>
        </div>
        <div class="compte-bloc">
            <div class="section-titre-or">Modifier mes informations</div>
            <?php if (isset($_SESSION['succes_compte'])): ?>
                <div class="alert alert-succes"><?= htmlspecialchars($_SESSION['succes_compte']) ?></div>
                <?php unset($_SESSION['succes_compte']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['erreur_compte'])): ?>
                <div class="alert alert-erreur"><?= htmlspecialchars($_SESSION['erreur_compte']) ?></div>
                <?php unset($_SESSION['erreur_compte']); ?>
            <?php endif; ?>
            <form action="verif_email.php" method="POST">
                <div class="champ-form">
                    <label>Adresse email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($compte['email']) ?>" required>
                </div>
                <button type="submit" class="bouton bouton-contour-or bouton-hover-sombre">Modifier mes infos</button>
            </form>
        </div>
    </div>
    <div class="compte-bloc compte-bloc-danger">
        <div class="section-titre-danger">Zone de danger</div>
        <div class="compte-alerte-danger">
            <strong>⚠ Attention</strong> — La suppression est définitive. Toutes vos données et réservations seront
            supprimées.
        </div>
        <form id="idFormulaireSuppression" action="supprimer_compte.php" method="POST">
            <input type="hidden" name="action" value="supprimer">
            <button type="submit" id="idBoutonSupprimer" class="bouton bouton-principal bouton-hover-sombre">Supprimer
                mon compte</button>
        </form>
    </div>
</div>
<?php
include 'Assets/footer.php';
?>