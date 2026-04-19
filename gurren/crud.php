<?php
require_once 'db.php';

$action = $_POST['action'] ?? '';

// AJOUTER
if ($action === 'ajouter') {
    $stmt = getDB()->prepare("INSERT INTO personnages (nom, description) VALUES (:nom, :desc)");
    $stmt->execute([':nom' => $_POST['nom'], ':desc' => $_POST['description']]);
    header('Location: index.php');
    exit;
}

// MODIFIER
if ($action === 'modifier') {
    $stmt = getDB()->prepare("UPDATE personnages SET nom = :nom, description = :desc WHERE id = :id");
    $stmt->execute([':nom' => $_POST['nom'], ':desc' => $_POST['description'], ':id' => $_POST['id']]);
    header('Location: index.php');
    exit;
}

// SUPPRIMER
if ($action === 'supprimer') {
    $stmt = getDB()->prepare("DELETE FROM personnages WHERE id = :id");
    $stmt->execute([':id' => $_POST['id']]);
    header('Location: index.php');
    exit;
}