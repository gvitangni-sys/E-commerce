<?php
require_once(__DIR__ . '/../config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? null;
    $livreur_id = $_POST['livreur_id'] ?? null;
    $date_livraison = $_POST['date_livraison'] ?? null;

    if ($order_id && $livreur_id && $date_livraison) {
        // Vérifie si une ligne existe déjà pour cette commande
        $check = $pdo->prepare("SELECT id FROM livraisons WHERE order_id = ?");
        $check->execute([$order_id]);
        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Mise à jour
            $stmt = $pdo->prepare("UPDATE livraisons SET livreur_id = ?, date_heure_livraison = ?, statut = 'prévu' WHERE order_id = ?");
            $stmt->execute([$livreur_id, $date_livraison, $order_id]);
        } else {
            // Récupération du client et de son adresse depuis la commande
            $query = $pdo->prepare("SELECT user_id, adresse_id FROM orders WHERE id = ?");
            $query->execute([$order_id]);
            $order = $query->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                die("Commande introuvable.");
            }

            $client_id = $order['user_id'];
            $adresse_id = $order['adresse_id'];

            if (!$adresse_id) {
                die("Adresse ID manquante pour cette commande.");
            }

            // Vérification que cette adresse existe bien
            $check_addr = $pdo->prepare("SELECT id FROM user_addresses WHERE id = ?");
            $check_addr->execute([$adresse_id]);
            if (!$check_addr->fetch()) {
                die("Adresse ID invalide : $adresse_id");
            }

            // Insertion
            $stmt = $pdo->prepare("INSERT INTO livraisons (order_id, client_id, livreur_id, date_heure_livraison, statut, adresse_id)
                                   VALUES (?, ?, ?, ?, 'prévu', ?)");
            $stmt->execute([$order_id, $client_id, $livreur_id, $date_livraison, $adresse_id]);
        }
    }
}

header("Location: ../admin_orders.php");
exit;
