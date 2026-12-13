<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: show-bookings.php');
    exit;
}
if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Votre session a expiré. Rechargez la page puis réessayez.'];
    header('Location: show-bookings.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: show-bookings.php');
    exit;
}

$_SESSION['flash'] = ['type' => 'success', 'message' => 'La réservation a été supprimée.'];
$app->delete('DELETE FROM bookings WHERE id = :id', 'show-bookings.php', [':id' => $id]);
