<?php
require "../config/config.php";
require "../libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APPURL . '/food/cart.php');
    exit;
}
if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Votre session a expiré. Rechargez la page puis réessayez.'];
    header('Location: ' . APPURL . '/food/cart.php');
    exit;
}

$statement = $app->link->prepare('DELETE FROM cart WHERE user_id = :user_id');
$statement->execute([':user_id' => $_SESSION['user_id']]);
$_SESSION['flash'] = ['type' => 'success', 'message' => 'Votre panier a été vidé.'];
header('Location: ' . APPURL . '/food/cart.php');
exit;
