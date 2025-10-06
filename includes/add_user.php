<?php
// add_user.php
require_once(__DIR__ . '/../config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($pseudo && $password) {
        // Hachage du mot de passe
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insertion dans la base de données
        $stmt = $pdo->prepare("INSERT INTO users (pseudo, password) VALUES (?, ?)");
        $stmt->execute([$pseudo, $hashed]);
    }
}

header("Location: ../admin_users.php");
exit;
