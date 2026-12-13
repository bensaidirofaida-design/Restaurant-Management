<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: show-foods.php');
    exit;
}
if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Votre session a expiré. Rechargez la page puis réessayez.'];
    header('Location: show-foods.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: show-foods.php');
    exit;
}

$food = $app->selectOne('SELECT image FROM foods WHERE id = :id', [':id' => $id]);
if ($food) {
    $statement = $app->link->prepare('DELETE FROM foods WHERE id = :id');
    $statement->execute([':id' => $id]);

    $imagePath = __DIR__ . '/foods-images/' . basename($food->image);
    if (is_file($imagePath) && !is_link($imagePath)) {
        unlink($imagePath);
    }
}

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Le plat a été supprimé.'];
header('Location: show-foods.php');
exit;
