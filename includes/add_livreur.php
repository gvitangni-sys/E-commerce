<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// add_livreur.php
require_once(__DIR__ . '/../config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($nom && $telephone && $email && $password) {
        // Hachage du mot de passe
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO livreurs (nom, telephone, email, mot_de_passe) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $telephone, $email, $hashed]);
    }
}

header("Location: ../admin_livreurs.php");
exit;
