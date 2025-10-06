<?php
session_start();

// Nettoyage de la session
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Déconnexion</title>
    <meta http-equiv="refresh" content="2;url=login-livreur.php"> <!-- Redirige après 2 secondes -->
    <style>
        body {
            background-color: rgb(120, 65, 97);
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
        }
        .message {
            background-color: #ffffff;
            border: 1px solid #ddd;
            display: inline-block;
            padding: 30px 50px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="message">
        <h2>✅ Vous avez été déconnecté(e)</h2>
        <p>Redirection en cours vers la page de connexion...</p>
    </div>
</body>
</html>
