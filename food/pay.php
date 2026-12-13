<?php
require "../config/config.php";
require "../libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

$orderId = filter_var($_SESSION['order_id'] ?? null, FILTER_VALIDATE_INT);
$order = $orderId ? $app->selectOne(
    'SELECT id, total_price, status FROM orders WHERE id = :id AND user_id = :user_id',
    [':id' => $orderId, ':user_id' => $_SESSION['user_id']]
) : false;

if (!$order) {
    header('Location: ' . APPURL . '/users/orders.php');
    exit;
}

require "../includes/header.php";
?>

<div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Commande enregistrée</h1>
    </div>
</div>
</div>

<main class="container py-5">
    <div class="checkout-panel mx-auto p-4 p-md-5 text-center" style="max-width: 720px;">
        <div class="display-5 text-primary mb-3" aria-hidden="true">✓</div>
        <h2 class="h3 mb-3">Merci pour votre commande</h2>
        <p>Votre commande <strong>#<?php echo (int) $order->id; ?></strong> a bien été enregistrée.</p>
        <p class="h4">Total : DA <?php echo number_format((float) $order->total_price, 2, ',', ' '); ?></p>
        <p class="mb-4">Le paiement se fera à la livraison. Aucun paiement en ligne n’a été effectué ni aucune donnée bancaire collectée.</p>
        <a href="<?php echo APPURL; ?>/users/orders.php" class="btn btn-primary px-4 py-2">Suivre mes commandes</a>
    </div>
</main>

<?php require "../includes/footer.php"; ?>
