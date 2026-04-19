<?php
function getDB(): PDO {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=gurren_lagann;charset=utf8", "root", "", [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        die("Erreur connexion : " . $e->getMessage());
    }
    return $pdo;
}