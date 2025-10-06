<?php
// includes/livraison.php

function createLivraison(PDO $pdo, int $order_id, int $user_id): bool
{
    // Récupérer l'adresse de livraison
    $stmt = $pdo->prepare("SELECT id FROM user_addresses WHERE user_id = ? AND type = 'livraison' LIMIT 1");
    $stmt->execute([$user_id]);
    $adresse_id = $stmt->fetchColumn();
    if (!$adresse_id) return false;

    // Récupérer un livreur disponible (le premier pour l'instant)
    $stmt = $pdo->query("SELECT id FROM livreurs ORDER BY id ASC LIMIT 1");
    $livreur_id = $stmt->fetchColumn();
    if (!$livreur_id) return false;

    // Générer une date estimée de livraison : +2 jours ouvrés
    $date_livraison = (new DateTime())->modify('+2 weekdays')->format('Y-m-d H:i:s');

    // Insérer la ligne de livraison
    $stmt = $pdo->prepare("INSERT INTO livraisons (order_id, client_id, adresse_id, livreur_id, date_heure_livraison, statut)
                           VALUES (?, ?, ?, ?, ?, 'prévu')");

    return $stmt->execute([$order_id, $user_id, $adresse_id, $livreur_id, $date_livraison]);
}
