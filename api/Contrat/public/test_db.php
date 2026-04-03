<?php
// Identifiants IUT (vérifie bien ceux-là)
$host = 'rentpark-db-service';
$db   = 'dbaltixier1';
$user = 'altixier1';
$pass = 'achanger';

header('Content-Type: application/json');

try {
    echo "Tentative de connexion...\n";
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_TIMEOUT => 5, // On n'attend pas 100 ans
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "Connexion réussie !\n";

    // Test de lecture simple
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Nombre d'utilisateurs : " . $res['total'] . "\n";

} catch (PDOException $e) {
    echo "ERREUR : " . $e->getMessage();
}