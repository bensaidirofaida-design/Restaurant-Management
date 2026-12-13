<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

$error = '';
if (isset($_POST['submit'])) {
    $adminName = trim($_POST['adminname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif ($adminName === '' || strlen($adminName) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 200 || strlen($password) < 12) {
        $error = 'Vérifiez les champs. Le mot de passe doit contenir au moins 12 caractères.';
    } else {
        $existingAdmin = $app->selectOne(
            'SELECT id FROM admins WHERE email = :email LIMIT 1',
            [':email' => $email]
        );
        if ($existingAdmin) {
            $error = 'Cette adresse e-mail est déjà associée à un compte administrateur.';
        } else {
            try {
                $app->register(
                    'INSERT INTO admins (adminname, email, password) VALUES (:adminname, :email, :password)',
                    [
                        ':adminname' => $adminName,
                        ':email' => $email,
                        ':password' => password_hash($password, PASSWORD_DEFAULT),
                    ],
                    'admins.php'
                );
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23000') {
                    throw $exception;
                }
                $error = 'Cette adresse e-mail est déjà associée à un compte administrateur.';
            }
        }
    }
}

require "../layouts/header.php";
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Créer un administrateur</h1>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST" action="create-admins.php">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-group mb-3">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" id="email" class="form-control" maxlength="200" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="adminname">Nom d’administrateur</label>
                        <input type="text" name="adminname" id="adminname" class="form-control" maxlength="200" required>
                    </div>
                    <div class="form-group mb-4">
                        <label for="password">Mot de passe (12 caractères minimum)</label>
                        <input type="password" name="password" id="password" class="form-control" minlength="12" autocomplete="new-password" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Créer le compte</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require "../layouts/footer.php"; ?>
