<?php

require_once CORE . '/Database.php';
require_once VENDOR . '/PFI/API.php';

// items provenant de l'API
$apiItems = API::getItems();
$items = [];
$currentUserID = $_SESSION['id'] ?? 0;
$_SESSION['cart'] ??= [];

if (isset($_GET['add'])) {
    $id = (int) $_GET['add'];

    $_SESSION['cart'][] = [
        'item_id' => $id,
        'quantity' => 1
    ];
}

foreach ($apiItems as $apiItem) {

    $items[] = [

        'id' => $apiItem['id'],
        'name' => $apiItem['name'],
        'category' => $apiItem['category'],
        'picture' => $apiItem['picture'],
        'grade' => $apiItem['grade'],
        'price' => $apiItem['price'],
        'source' => 'api'

    ];

}

?>

<main class="catalog-container">

    <div class="catalog-header">
        <h1>Catalogue de métaux</h1>
        <p>Commandez dès maintenant.</p>
    </div>

    <div class="catalog-grid">

        <?php foreach ($items as $item): ?>

            <?php
            // Déterminer sur quel domaine est l'image pour avoir le bon URL
            $imgSource = IMG;

            if (!empty($item['source']) && $item['source'] == 'api') {
                $imgSource = API_CDN;
            }
            ?>

            <article class="product-card">
                <div class="product-material"><?= $item['category'] ?></div>
                <div class="img-container">
                    <img src="<?= $imgSource . '/' . $item['picture'] ?>" 
                        alt="un beau gros morceau de metal"
                        class="product-img" />
                </div>
                <div class="product-info">
                    <h3><?= $item['name'] ?></h3>
                    <div class="product-meta">
                        <span class="product-grade">Grade: <?= $item['grade'] ?></span>
                        <span class="product-price"><?= $item['price'] ?>$ / 12 po</span>
                    </div>
                    <a href="?add=<?= $item['id'] ?>" class="btn-primary">Ajouter au panier</a>
                </div>
            </article>

        <?php endforeach; ?>

    </div>
</main>