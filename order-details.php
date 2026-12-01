<?php

require_once 'core/error-exception.php';
require_once 'src/initialization.php';
require_once 'src/Page.php';

if (!IS_AUTH)
    header('Location: ' . Page::Connexion->url());

const ACTIVE_PAGE = Page::Orders;

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<?php include_once TEMPLATE . '/head.php'; ?>

<body>
    <div class="body-container">

        <?php include_once TEMPLATE . '/header.php'; ?>

        <div class="main-container">
            <?php include_once TEMPLATE . '/order-details-view.php' ?>
        </div>

        <?php include_once TEMPLATE . '/footer.php'; ?>
    </div>
</body>

</html>