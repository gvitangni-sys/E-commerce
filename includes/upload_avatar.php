<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newName = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $uploadPath = 'assets/img/users/' . $newName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                $stmt->execute([$uploadPath, $user_id]);

                $_SESSION['success'] = "Photo de profil mise à jour.";
            } else {
                $_SESSION['error'] = "Échec de l'enregistrement du fichier.";
            }
        } else {
            $_SESSION['error'] = "Format d’image non supporté.";
        }
    } else {
        $_SESSION['error'] = "Erreur lors de l’upload.";
    }

    header("Location: profile.php"); // ou autre page
    exit;
}
?>
