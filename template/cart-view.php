<?php

require_once VENDOR . '/PFI/API.php';

$message = null;
$cart = $_SESSION['cart'] ??= [];
$order = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $userId = (int) ($_SESSION['id'] ?? 0);

    $order = [
        'user_id' => $userId,
        'items' => $cart
    ];

    // $placeholderOrder = [
    //     'user_id' => $userId,
    //     'items' => [
    //         ['item_id' => 1, 'quantity' => 10],
    //         ['item_id' => 2, 'quantity' => 5],
    //         ['item_id' => 3, 'quantity' => 1]
    //     ]
    // ];

    $created = API::createOrder($order);

    if ($created) {
        $_SESSION['cart'] = [];
        header('Location: orders.php');
        exit;
    }

    $message = 'échec lors de la commande.';
}

?>

<main class="cart-container text-center">

    <div class="cart-header">
        <h1>Votre panier</h1>
    </div>

    <?php if ($message): ?>
        <p class="alert alert-danger"><?= $message ?></p>
    <?php endif; ?>

    <?php foreach ($cart as $item): ?>

        <article>
            <div>Item #<?= $item['item_id'] ?> — Qté : <?= $item['quantity'] ?></div>
        </article>

    <?php endforeach; ?>

    <form method="POST">
        <button type="submit" name="place_order" class="btn btn-primary">
            Passer la commande
        </button>
        <button type="submit" name="clear_cart" class="btn btn-secondary">
            vider le panier
        </button>
    </form>

</main>