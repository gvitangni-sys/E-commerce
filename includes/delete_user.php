<?php
// delete_user.php
require_once(__DIR__ . '/../config.php');

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../admin_users.php");
exit;
