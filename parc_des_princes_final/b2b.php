<?php
// On inclut la connexion à la BDD pour récupérer les offres et les zones
require_once 'Assets/connexion_bdd.php';
// --- DEBUT DU BLOC DE TRAITEMENT B2B ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_offre = $_POST['id_offre'];
    $date_resa = $_POST['date'];
    $nb_pers = $_POST['nb_personne'];
    $id_zone = $_POST['id_zone'];
    // On récupère l'id du compte en session
    session_start();
    $id_compte = $_SESSION['id_compte'] ?? 1;
    // On génère une description personnalisée avec le nombre de personnes
    $description_b2b = "Réservation d'espace pro pour " . $nb_pers . " personnes.";
    // Insertion de l'événement B2B dans la BDD
    $stmtEv = $pdo->prepare("INSERT INTO Evenement (nom, date, description, id_offre) VALUES (?, ?, ?, ?)");
    $stmtEv->execute(["Événement B2B", $date_resa, $description_b2b, $id_offre]);
    // Récupération de l'ID de l'événement généré
    $id_evenement = $pdo->lastInsertId();
    // Création de la réservation liée à l'utilisateur dans la table Reserver
    $stmtRes = $pdo->prepare("INSERT INTO Reserver (id_compte, id_evenement) VALUES (?, ?)");
    $stmtRes->execute([$id_compte, $id_evenement]);
    // Redirection vers la page d'accueil
    header('Location: mon_compte.php');
    exit();
}
// Requête pour récupérer les offres B2B depuis la BDD
$stmtOffres = $pdo->query("SELECT id_offre, nom, description, type_public, url_img FROM Offre WHERE type_offre = 'b2b' ORDER BY nom ASC");
$offres = $stmtOffres->fetchAll();
// Requête pour récupérer les zones disponibles depuis la BDD
$stmtZones = $pdo->query("SELECT id_zone, nom, surface_m2, url_img FROM Zone ORDER BY nom ASC");
$zones = $stmtZones->fetchAll();
// Requête pour récupérer le nom de l'événement B2B depuis la BDD
$stmtEvenement = $pdo->query("SELECT nom FROM Evenement WHERE nom = 'BUSINESS TO BUSINESS' LIMIT 1");
$evenement = $stmtEvenement->fetch();
include 'Assets/header.php';
?>
<div class="barre-ariane">
    <div class="contenant">
        <div class="fil-ariane">
            <a href="index.php">Accueil</a><span class="fil-ariane-sep">›</span>
            <a href="reservation.php">Réservation</a><span class="fil-ariane-sep">›</span>
            <span class="fil-ariane-actif">Location d'espace professionnel</span>
        </div>
    </div>
</div>
<div class="stadium-hero">
    <div class="contenant">
        <div class="accroche"><?= htmlspecialchars($evenement['nom']) ?></div>
        <h1 class="titre-reservation">Location d'espace professionnel</h1>
        <p class="sous-titre-reservation">Type d'événement, espace, dates et participants.</p>
    </div>
</div>
<div class="b2b-formulaire-section">
    <div class="contenant">
        <form method="POST" action="b2b.php">
            <div class="section-titre-or">Sélectionnez un type d'événement</div>
            <div class="grille-choix-offres-b2b">
                <?php foreach ($offres as $offre): ?>
                    <label class="carte-choix-offre">
                        <input class="radio-cache" type="radio" name="id_offre" value="<?= $offre['id_offre'] ?>" required>
                        <div class="carte-contenu-offre">
                            <img class="carte-img-offre" src="<?= htmlspecialchars($offre['url_img']) ?>"
                                alt="<?= htmlspecialchars($offre['nom']) ?>">
                            <div class="carte-infos-offre">
                                <div class="carte-nom-offre"><?= htmlspecialchars($offre['nom']) ?></div>
                                <div class="carte-prix-offre">Sur devis</div>
                                <div class="carte-meta-offre">
                                    <span><?= htmlspecialchars($offre['type_public']) ?></span>
                                </div>
                                <div class="carte-desc-offre"><?= htmlspecialchars($offre['description']) ?></div>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="section-titre-or">Sélectionnez un espace</div>
            <div class="grille-choix-zones">
                <?php foreach ($zones as $zone): ?>
                    <label class="carte-choix-offre">
                        <input class="radio-cache" type="radio" name="id_zone" value="<?= $zone['id_zone'] ?>" required>
                        <div class="carte-contenu-offre">
                            <img class="carte-img-offre carte-img-zone" src="<?= htmlspecialchars($zone['url_img']) ?>"
                                alt="<?= htmlspecialchars($zone['nom']) ?>">
                            <div class="carte-infos-offre">
                                <div class="carte-nom-offre"><?= htmlspecialchars($zone['nom']) ?></div>
                                <div class="carte-surface-zone">~<?= number_format($zone['surface_m2'], 0, ',', ' ') ?> m²
                                </div>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="section-titre-or">Informations de l'événement</div>
            <div class="grille-infos-visite">
                <div class="champ-form">
                    <label for="date">Date souhaitée</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="champ-form">
                    <label for="nb_personne">Nombre de participants</label>
                    <input type="number" id="nb_personne" name="nb_personne" min="1" max="2000" value="10" required>
                </div>
            </div>
            <div class="b2b-info">
                ⚠ Les offres B2B sont <strong>sur devis</strong>. Notre équipe vous contactera sous 48h pour confirmer
                et établir un devis personnalisé.
            </div>
            <button type="submit" class="bouton bouton-principal bouton-hover-sombre bouton-reserver">Soumettre la
                demande →</button>
        </form>
    </div>
</div>
<?php
include 'Assets/footer.php';
?>