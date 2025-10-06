<?php
require_once("config.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data) && $data['transaction']['status'] === 'ACCEPTED') {
    $tx_id = $data['transaction']['transaction_id'];
    $amount = $data['transaction']['amount'];
    $user_pseudo = $data['transaction']['customer_name'];

    // Récupérer l'ID utilisateur (en supposant que le pseudo est unique)
    $stmt = $pdo->prepare("SELECT id FROM users WHERE pseudo = ?");
    $stmt->execute([$user_pseudo]);
    $user = $stmt->fetch();

    if ($user) {
        $user_id = $user['id'];

        // Créer une commande
        $order_stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, total_amount, status) VALUES (?, ?, ?, ?)");
        $order_number = $tx_id;
        $status = "payée";
        $order_stmt->execute([$order_number, $user_id, $amount, $status]);

        $order_id = $pdo->lastInsertId();

        // Copier les articles du panier dans order_items
        $cart_stmt = $pdo->prepare("SELECT * FROM cart_items WHERE user_id = ?");
        $cart_stmt->execute([$user_id]);
        $cart_items = $cart_stmt->fetchAll();

        $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

        foreach ($cart_items as $item) {
            $product_id = $item['product_id'];
            $qty = $item['quantity'];

            // Prix actuel du produit
            $p_stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $p_stmt->execute([$product_id]);
            $price = $p_stmt->fetchColumn();

            $item_stmt->execute([$order_id, $product_id, $qty, $price]);
        }

        // Vider le panier
        $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?")->execute([$user_id]);

        // Log optionnel
        $pdo->prepare("INSERT INTO payment_logs (transaction_id, user_name, amount, status) VALUES (?, ?, ?, ?)")
            ->execute([$tx_id, $user_pseudo, $amount, 'ACCEPTED']);
    }
}

http_response_code(200); // Obligatoire

// après vérification du paiement :
createLivraison($pdo, $order_id, $user_id);
?>
