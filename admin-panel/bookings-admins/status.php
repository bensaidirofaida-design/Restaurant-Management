<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: show-bookings.php');
    exit;
}

$error = '';
if (isset($_POST['submit'])) {
    $status = $_POST['status'] ?? '';
    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif (!in_array($status, ['Pending', 'Confirmed', 'Done'], true)) {
        $error = 'Veuillez choisir un statut valide.';
    } else {
        $app->update(
            'UPDATE bookings SET status = :status WHERE id = :id',
            [':status' => $status, ':id' => $id],
            'show-bookings.php'
        );
    }
}

require "../layouts/header.php";
?>
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <h1 class="h5 mb-4">Mettre à jour le statut de la réservation</h1>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST" action="status.php?id=<?php echo (int) $id; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-group mb-4">
                        <label for="status">Statut</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="">Choisir le statut</option>
                            <option value="Pending">En attente</option>
                            <option value="Confirmed">Confirmée</option>
                            <option value="Done">Terminée</option>
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require "../layouts/footer.php"; ?>
