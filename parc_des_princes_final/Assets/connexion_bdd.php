<?php
$hote = 'localhost';
$base = 'parc_des_princes_bdd';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
try {
    $dsn = 'mysql:host=' . $hote . ';dbname=' . $base . ';charset=' . $charset;
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Si la connexion échoue, on arrête tout et on affiche l'erreur
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
?>