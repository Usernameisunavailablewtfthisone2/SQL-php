<?php
$pdo = new PDO('mysql:host=localhost;dbname=catalogue_livres', 'root', '');

// Afficher tous les livres
echo "<h2>Tous les livres</h2>";
$tous = $pdo->query("SELECT * FROM livres");
foreach ($tous as $livre) {
    echo $livre['titre'] . " - " . $livre['auteur'] . " (" . $livre['annee_publication'] . ")<br>";
}

// Filtrer après 2000, triés par titre
echo "<h2>Livres publiés après 2000 (triés par titre)</h2>";
$filtres = $pdo->query("SELECT * FROM livres WHERE annee_publication > 2000 ORDER BY titre");
foreach ($filtres as $livre) {
    echo $livre['titre'] . " - " . $livre['auteur'] . " (" . $livre['annee_publication'] . ")<br>";
}
?>