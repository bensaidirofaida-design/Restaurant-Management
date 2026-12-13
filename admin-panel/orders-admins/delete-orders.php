<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: show-orders.php');
    exit;
}
if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Votre session a expiré. Rechargez la page puis réessayez.'];
    header('Location: show-orders.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: show-orders.php');
    exit;
}

$_SESSION['flash'] = ['type' => 'success', 'message' => 'La commande a été supprimée.'];
$app->delete('DELETE FROM orders WHERE id = :id', 'show-orders.php', [':id' => $id]);
