<?php

require_once VENDOR . '/PFI/API.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $userId = (int) ($_SESSION['id'] ?? 0);
    
    $placeholderOrder = [
        'user_id' => $userId,
        'items' => [
            ['item_id' => 1, 'quantity' => 10],
            ['item_id' => 2, 'quantity' => 5],
            ['item_id' => 3, 'quantity' => 1]
        ]
    ];

    var_dump($placeholderOrder);

    $created = API::createOrder($placeholderOrder);

    if ($created) {
         header('Location: orders.php');
        exit;
    }

    $message = 'échec lors de la commande.';
}

?>

<main class="cart-container">

    <div class="cart-header">
        <h1>Votre panier</h1>
    </div>

    <?php if ($message): ?>
        <p class="alert alert-danger"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <button type="submit" name="place_order" class="btn btn-primary">
            Passer la commande
        </button>
    </form>

</main>