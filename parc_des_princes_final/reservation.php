<?php
// On inclut la connexion à la BDD pour récupérer les offres
require_once 'Assets/connexion_bdd.php';
// Requête pour récupérer les offres Stadium Tour depuis la BDD
$stmtStadium = $pdo->query("SELECT id_offre, nom, tarif FROM Offre WHERE type_offre = 'stadium_tour' ORDER BY tarif ASC");
$offresStadium = $stmtStadium->fetchAll();
// Requête pour récupérer les offres B2B depuis la BDD
$stmtB2B = $pdo->query("SELECT id_offre, nom FROM Offre WHERE type_offre = 'b2b' ORDER BY nom ASC");
$offresB2B = $stmtB2B->fetchAll();
// Requête pour récupérer le nom et la description de l'événement Stadium Tour depuis la BDD
$stmtEvStadium = $pdo->query("SELECT nom, description FROM Evenement WHERE nom = 'Stadium Tour' LIMIT 1");
$evenementStadium = $stmtEvStadium->fetch();
// Requête pour récupérer le nom et la description de l'événement B2B depuis la BDD
$stmtEvB2B = $pdo->query("SELECT nom, description FROM Evenement WHERE nom = 'BUSINESS TO BUSINESS' LIMIT 1");
$evenementB2B = $stmtEvB2B->fetch();
include 'Assets/header.php';
?>
<section class="reservation-entete">
    <div class="contenant">
        <p class="accroche">Réservation</p>
        <h1 class="titre-reservation">Choisissez votre expérience</h1>
        <p class="sous-titre-reservation">Sélectionnez le type de réservation qui correspond à votre projet.</p>
    </div>
</section>
<section class="section-offres">
    <div class="contenant">
        <div class="grille-offres">
            <div class="carte-offre">
                <img src="img/stadium_tour.webp" alt="" class="carte-image">
                <div class="carte-contenu">
                    <h2 class="carte-titre"><?= htmlspecialchars($evenementStadium['nom']) ?></h2>
                    <p class="carte-description"><?= htmlspecialchars($evenementStadium['description']) ?></p>
                    <ul class="carte-liste">
                        <?php foreach ($offresStadium as $offre): ?>
                            <li class="carte-item">
                                <span class="offre-nom"><?= htmlspecialchars($offre['nom']) ?></span>
                                <span class="offre-prix"><?= number_format($offre['tarif'], 0, ',', '') ?>€</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="carte-action">
                        <a href="stadium_tour.php"
                            class="bouton bouton-principal bouton-hover-sombre lien-reservation">Réserver maintenant</a>
                    </div>
                </div>
            </div>
            <div class="carte-offre">
                <img src="img/parc_interieur.webp" alt="" class="carte-image">
                <div class="carte-contenu">
                    <h2 class="carte-titre"><?= htmlspecialchars($evenementB2B['nom']) ?></h2>
                    <p class="carte-description"><?= htmlspecialchars($evenementB2B['description']) ?></p>
                    <ul class="carte-liste">
                        <?php foreach ($offresB2B as $offre): ?>
                            <li class="carte-item">
                                <span class="offre-nom"><?= htmlspecialchars($offre['nom']) ?></span>
                                <span class="offre-prix">Sur devis</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="carte-action">
                        <a href="b2b.php" class="bouton bouton-principal bouton-hover-sombre lien-reservation">Réserver
                            un espace</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
include 'Assets/footer.php';
?>