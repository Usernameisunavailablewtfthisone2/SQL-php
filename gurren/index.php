<?php
require_once 'db.php';

// Récupère tous les personnages
$persos = getDB()->query("SELECT * FROM personnages")->fetchAll();

// Récupère le personnage à modifier si demandé
$edition = null;
if (isset($_GET['id'])) {
    $stmt = getDB()->prepare("SELECT * FROM personnages WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
    $edition = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD Personnages</title>
</head>
<body>

    <!-- Formulaire ajouter / modifier -->
    <h2><?= $edition ? 'Modifier' : 'Ajouter' ?> un personnage</h2>
    <form method="POST" action="crud.php">
        <input type="hidden" name="action" value="<?= $edition ? 'modifier' : 'ajouter' ?>">
        <?php if ($edition): ?>
            <input type="hidden" name="id" value="<?= $edition['id'] ?>">
        <?php endif; ?>

        <label>Nom</label><br>
        <input type="text" name="nom" value="<?= htmlspecialchars($edition['nom'] ?? '') ?>" required><br><br>

        <label>Description</label><br>
        <textarea name="description" required><?= htmlspecialchars($edition['description'] ?? '') ?></textarea><br><br>

        <button type="submit"><?= $edition ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($edition): ?>
            <a href="index.php">Annuler</a>
        <?php endif; ?>
    </form>

    <hr>

    <!-- Liste des personnages -->
    <h2>Liste</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($persos as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['description']) ?></td>
            <td>
                <!-- Modifier -->
                <a href="index.php?id=<?= $p['id'] ?>">Modifier</a>

                <!-- Supprimer -->
                <form method="POST" action="crud.php" style="display:inline"
                      onsubmit="return confirm('Supprimer ce personnage ?')">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>