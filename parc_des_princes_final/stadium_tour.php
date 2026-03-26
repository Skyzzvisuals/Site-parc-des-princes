<?php
session_start();
// On inclut la connexion à la BDD pour récupérer les offres
require_once 'Assets/connexion_bdd.php';
// On vérifie que l'utilisateur est connecté, sinon on le redirige
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
// On vérifie si le formulaire a été envoyé
//AIDE ia pour le traitement des données du formulaire dans la BBD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $id_offre = $_POST['id_offre'];
    $date_resa = $_POST['date'];
    $creneau = $_POST['creneau'];
    $nb_pers = $_POST['nb_personne'];
    // On récupère l'id du compte en session
    $id_compte = $_SESSION['id_compte'] ?? 1;
    // Insertion de l'événement de visite
    $stmtEv = $pdo->prepare("INSERT INTO Evenement (nom, date, heure, id_offre) VALUES (?, ?, ?, ?)");
    $stmtEv->execute(["Visite Stadium Tour", $date_resa, $creneau, $id_offre]);
    // Récupération de l'ID généré
    $id_evenement = $pdo->lastInsertId();
    // Création de la réservation liée à l'utilisateur
    $stmtRes = $pdo->prepare("INSERT INTO Reserver (id_compte, id_evenement) VALUES (?, ?)");
    $stmtRes->execute([$id_compte, $id_evenement]);
    // Redirection vers la page compte pour confirmer
    header('Location: mon_compte.php');
    exit();
}
// Requête pour récupérer les données dans la BDD d'évenement et offre
$stmt = $pdo->query("SELECT id_offre, nom, description, tarif, duree, type_public, url_img FROM Offre WHERE type_offre = 'stadium_tour' ORDER BY tarif ASC");
$offres = $stmt->fetchAll();
// Récupère tous les créneaux des offres Stadium Tour depuis la BDD
$stmtCreneaux = $pdo->query("SELECT creneau FROM Offre WHERE type_offre = 'stadium_tour'");
$creneaux = [];
foreach ($stmtCreneaux->fetchAll() as $ligne) {
    // explode() découpe la chaîne '10h00,11h00,...' en tableau
    $creneaux = array_merge($creneaux, explode(',', $ligne['creneau']));
}
// array_unique() supprime les doublons
$creneaux = array_unique($creneaux);
sort($creneaux); // Trie les heures dans l'ordre chronologique
include 'Assets/header.php';
?>
<div class="barre-ariane">
    <div class="contenant">
        <nav class="fil-ariane">
            <a href="index.php">Accueil</a> <span class="fil-ariane-sep">&rsaquo;</span>
            <a href="reservation.php">Réservation</a> <span class="fil-ariane-sep">&rsaquo;</span>
            <span class="fil-ariane-actif">Stadium Tour</span>
        </nav>
    </div>
</div>
<section class="stadium-hero">
    <div class="contenant">
        <p class="accroche">Stadium Tour</p>
        <h1 class="titre-reservation">Formulaire de réservation</h1>
        <p class="sous-titre-reservation">Choisissez une offre, une date et un créneau.</p>
    </div>
</section>
<section class="stadium-formulaire-section">
    <div class="contenant">
        <form method="POST" action="stadium_tour.php" class="stadium-form">
            <h2 class="section-titre-or">Sélectionnez une offre</h2>
            <div class="grille-choix-offres">
                <?php foreach ($offres as $offre): ?>
                    <label class="carte-choix-offre">
                        <input type="radio" name="id_offre" value="<?= $offre['id_offre'] ?>" class="radio-cache" required>
                        <div class="carte-contenu-offre">
                            <img src="<?= htmlspecialchars($offre['url_img']) ?>"
                                alt="<?= htmlspecialchars($offre['nom']) ?>" class="carte-img-offre">
                            <div class="carte-infos-offre">
                                <h3 class="carte-nom-offre"><?= htmlspecialchars($offre['nom']) ?></h3>
                                <div class="carte-prix-offre"><?= number_format($offre['tarif'], 0, ',', '') ?>€ / Personne
                                </div>
                                <div class="carte-meta-offre">
                                    <span>⏱ <?= $offre['duree'] ?>min</span>
                                    <span>👥 <?= htmlspecialchars($offre['type_public']) ?></span>
                                </div>
                                <p class="carte-desc-offre"><?= htmlspecialchars($offre['description']) ?></p>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            <h2 class="section-titre-or">Informations de visite</h2>
            <div class="grille-infos-visite">
                <div class="champ-form">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="champ-form">
                    <label for="nb_personne">Nombre de personnes</label>
                    <input type="number" id="nb_personne" name="nb_personne" min="1" max="50" value="1" required>
                </div>
            </div>
            <h2 class="section-titre-or">Créneau horaire</h2>
            <div class="champ-form champ-creneau">
                <label for="creneau">Heure de départ</label>
                <select id="creneau" name="creneau" required>
                    <option value="">-- Choisissez un créneau --</option>
                    <?php foreach ($creneaux as $creneau): ?>
                        <option value="<?= htmlspecialchars(trim($creneau)) ?>"><?= htmlspecialchars(trim($creneau)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="bouton bouton-principal bouton-reserver">Réserver →</button>
        </form>
    </div>
</section>
<?php
include 'Assets/footer.php';
?>