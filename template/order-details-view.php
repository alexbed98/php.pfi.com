<?php

// require_once SRC . '/OrderDAL.php';
require_once CORE . '/Database.php';
require_once VENDOR . '/PFI/API.php';

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    header('Location: orders.php');
    exit;
}

// items provenant de l'API
$order = API::getOrderDetails($orderId);

if (!$order) {
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['status'])) {
    $newStatus = $_POST['status'];

    $updated = API::updateOrder($orderId, $newStatus);

    if ($updated) {
         header('Location: order-details.php?id=' . urlencode((string) $orderId));
        exit;
    }
}

# separation de la date et de l'heure pcq cest au format timw sql -> 2026-11-29T16:34:02.000Z
$sections = explode('T', $order['time']);
$date = $sections[0];
$hour = substr($sections[1] ?? '', 0, 8);

?>

<main class="orders-container">

    <div class="orders-header">
        <h1 class="text-center">Vos commandes</h1>

        <!--Ligne qui contient des colonnes-Row-->
        <div class="row justify-content-center">

            <!--Colonne-Column-->
            <div class="col-lg-6 d-flex align-items-stretch">

                <!--Carte-Card-->
                <div class="card mt-4 w-100">

                    <div class="card-body d-flex flex-column">

                        <div class="d-flex justify-content-between align-items-center gap-4 mb-3">
                            <h5 class="card-title mb-0">Commande #<?= $order['id'] ?></h5>
                            <p class="card-text mb-0">état: <?= $order['status'] ?></p>
                            <p class="card-text mb-0">date: <?= $date ?></p>
                            <p class="card-text mb-0">heure: <?= $hour ?></p>
                        </div>

                        <hr>

                        <div class="card-body d-flex flex-column">

                            <?php
                            $total = 0;
                            $items = $order['items'] ?? [];
                            foreach ($items as $item):
                                $subTotal = $item['total_price'];
                                $total += $subTotal;
                                ?>
                                <div>
                                    <p><?= $item['name'] ?? $item['total_price'] ?></p>
                                    <p>prix unitaire: <?= number_format($item['unit_price'], 2) ?> $</p>
                                    <p>quantité: <?= $item['quantity'] ?></p>
                                    <p>sous-total: <?= number_format($item['total_price'], 2) ?> $</p>
                                </div>

                                <hr>

                            <?php endforeach; ?>

                            <div>
                                Total: <p><?= number_format($total, 2) ?>$</p>
                            </div>

                        </div>

                        <?php if ($order['status'] !== 'completed'): ?>
                            <?php $nextStatus = $order['status'] === 'pending' ? 'on hold' : 'pending'; ?>
                            <form method="POST" action="order-details.php?id=<?= $order['id'] ?>" class="mt-auto">
                                <input type="hidden" name="status" value="<?= $nextStatus ?>">
                                <button type="submit" name="action" value="toggle_status" class="btn btn-primary w-100">
                                    <?= $order['status'] === 'pending' ? 'Mettre la commande en attente' : 'Activer la commande' ?>
                                </button>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
            <!--Colonne-->

        </div>
        <!--Ligne-->
    </div>

</main>