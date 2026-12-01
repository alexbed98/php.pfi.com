<?php

// require_once SRC . '/OrderDAL.php';
require_once CORE . '/Database.php';
require_once VENDOR . '/PFI/API.php';

// items provenant de l'API
$apiOrders = API::getOrders();
$orders = [];
$currentUserID = $_SESSION['id'] ?? 0;

foreach ($apiOrders as $apiOrder) {

    if (($apiOrder['user_id'] ?? $apiOrder['userId'] ?? 0) != $currentUserID) {
        continue;
    }

    # separation de la date et de l'heure pcq cest au format timw sql -> 2026-11-29T16:34:02.000Z
    $sections = explode('T', $apiOrder['time']);
    $date = $sections[0];
    $hour = substr($sections[1] ?? '', 0, 8);

    $orders[] = [

        'id' => $apiOrder['id'],
        'status' => $apiOrder['status'],
        'date' => $date,
        'hour' => $hour

    ];

}

?>

<main class="orders-container">

    <div class="orders-header">
        <h1>Vos commandes</h1>

        <!--Ligne qui contient des colonnes-Row-->
        <div class="row">

            <?php foreach ($orders as $order): ?>

                <!--Colonne-Column-->
                <div class="col-lg-4 d-flex align-items-stretch">

                    <!--Carte-Card-->
                    <div class="card mt-4 ">

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title">Commande #<?= $order['id'] ?></h5>
                            <p class="card-text ">état: <?= $order['status'] ?></p>
                            <p class="card-text ">date: <?= $order['date'] ?></p>
                            <p class="card-text ">heure: <?= $order['hour'] ?></p>

                            <a href="order-details.php?id=<?= $order['id'] ?>" class="btn btn-primary mt-auto">
                                Voir les détails de la commande
                            </a>

                        </div>
                    </div>

                </div>
                <!--Colonne-->

            <?php endforeach; ?>

        </div>
        <!--Ligne-->
    </div>

</main>