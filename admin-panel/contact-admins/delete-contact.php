<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: recievedmess.php');
    exit;
}
if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Votre session a expiré. Rechargez la page puis réessayez.'];
    header('Location: recievedmess.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: recievedmess.php');
    exit;
}

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Le message a été supprimé.'];
$app->delete('DELETE FROM contact WHERE id = :id', 'recievedmess.php', [':id' => $id]);
