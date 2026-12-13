<?php
require "../../config/config.php";
require "../../libs/App.php";

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(404);
    exit;
}

$app = new App();
$app->startingSession();
$adminCount = $app->selectOne('SELECT COUNT(*) AS total FROM admins');
if ((int) $adminCount->total > 0) {
    header('Location: ' . ADMINURL . '/admins/login-admins.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminName = trim($_POST['adminname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif ($adminName === '' || strlen($adminName) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 200 || strlen($password) < 12) {
        $error = 'Vérifiez les champs. Le mot de passe doit contenir au moins 12 caractères.';
    } else {
        $lockName = 'restoran_first_admin_setup';
        $lock = $app->selectOne('SELECT GET_LOCK(:lock_name, 5) AS acquired', [':lock_name' => $lockName]);

        if (!$lock || (int) $lock->acquired !== 1) {
            $error = 'La configuration est déjà en cours. Veuillez réessayer.';
        } else {
            try {
                $adminCount = $app->selectOne('SELECT COUNT(*) AS total FROM admins');
                if ((int) $adminCount->total > 0) {
                    header('Location: ' . ADMINURL . '/admins/login-admins.php');
                    exit;
                }

                $statement = $app->link->prepare(
                    'INSERT INTO admins (adminname, email, password) VALUES (:adminname, :email, :password)'
                );
                $statement->execute([
                    ':adminname' => $adminName,
                    ':email' => $email,
                    ':password' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Compte administrateur créé. Connectez-vous.'];
                header('Location: ' . ADMINURL . '/admins/login-admins.php');
                exit;
            } catch (PDOException $exception) {
                error_log('Initial administrator setup error: ' . $exception->getMessage());
                $error = 'Le compte administrateur n’a pas pu être créé. Vérifiez la base de données.';
            } finally {
                $releaseLock = $app->link->prepare('SELECT RELEASE_LOCK(:lock_name)');
                $releaseLock->execute([':lock_name' => $lockName]);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Configuration du premier administrateur — Restoran</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../styles/style.css" rel="stylesheet">
</head>
<body>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <section class="card">
                    <div class="card-body">
                        <h1 class="h3 mb-3">Créer le premier administrateur</h1>
                        <p>Cette configuration n’est accessible que depuis la machine locale et disparaît dès qu’un administrateur existe.</p>
                        <?php if ($error !== '') : ?>
                            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <form method="POST" action="setup-admin.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="form-group mb-3">
                                <label for="adminname">Nom d’administrateur</label>
                                <input type="text" name="adminname" id="adminname" class="form-control" maxlength="200" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">E-mail</label>
                                <input type="email" name="email" id="email" class="form-control" maxlength="200" required>
                            </div>
                            <div class="form-group mb-4">
                                <label for="password">Mot de passe (12 caractères minimum)</label>
                                <input type="password" name="password" id="password" class="form-control" minlength="12" autocomplete="new-password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Créer le compte</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
