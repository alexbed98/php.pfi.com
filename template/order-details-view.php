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

# separation de la date et de l'heure pcq cest au format timw sql -> 2026-11-29T16:34:02.000Z
$sections = explode('T', $order['time']);
$date = $sections[0];
$hour = substr($sections[1] ?? '', 0, 8);

?>

<main class="orders-container">

    <div class="orders-header">
        <h1>Vos commandes</h1>

        <!--Ligne qui contient des colonnes-Row-->
        <div class="row">

            <!--Colonne-Column-->
            <div class="col-lg-4 d-flex align-items-stretch">

                <!--Carte-Card-->
                <div class="card mt-4 ">

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">Commande #<?= $order['id'] ?></h5>
                        <p class="card-text ">état: <?= $order['status'] ?></p>
                        <p class="card-text ">date: <?= $date ?></p>
                        <p class="card-text ">heure: <?= $hour ?></p>

                        <?php if ($order['status'] !== 'completed'): ?>
                            <a href="order-details.php?id=<?= $order['id'] ?>" class="btn btn-primary mt-auto">
                                <?= $order['status'] === 'pending' ? 'Mettre la commande en attente' : 'Activer la commande' ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
            <!--Colonne-->

        </div>
        <!--Ligne-->
    </div>

</main>