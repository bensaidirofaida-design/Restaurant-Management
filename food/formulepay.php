<?php
require "../config/config.php";
require "../libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

require "../includes/header.php";
?>

<main class="container py-5">
    <div class="checkout-panel mx-auto p-4 p-md-5 text-center" style="max-width: 720px;">
        <h1 class="h2 mb-3">Paiement en ligne indisponible</h1>
        <p>Cette application ne traite pas les cartes bancaires. Ne saisissez aucune donnée de paiement ici. Le règlement des commandes enregistrées se fait à la livraison.</p>
        <a href="<?php echo APPURL; ?>/users/orders.php" class="btn btn-primary">Voir mes commandes</a>
    </div>
</main>

<?php require "../includes/footer.php"; ?>
