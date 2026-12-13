<?php require "../config/config.php"; ?>
<?php require "../libs/App.php"; ?>
<?php 

    $app = new App;   
    $app->startingSession();
    $app->validateSession();
    $error = '';

    if(isset($_POST['submit'])) {

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $plainPassword = $_POST['password'] ?? '';

        if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
            $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
        } elseif ($username === '' || strlen($username) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 200 || strlen($plainPassword) < 8) {
            $error = 'Vérifiez votre nom, votre adresse e-mail et choisissez un mot de passe de 8 caractères minimum.';
        } else {
            $existingUser = $app->selectOne(
                'SELECT id FROM users WHERE email = :email LIMIT 1',
                [':email' => $email]
            );
            if ($existingUser) {
                $error = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
                $arr = [
                    ":username" => $username,
                    ":email" => $email,
                    ":password" => password_hash($plainPassword, PASSWORD_DEFAULT),
                ];

                try {
                    $app->register($query, $arr, "login.php");
                } catch (PDOException $exception) {
                    if ($exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    $error = 'Cette adresse e-mail est déjà utilisée.';
                }
            }
        }

    }

?>
<?php require "../includes/header.php"; ?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Inscription</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="../index.php">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="#">Inscrivez-vous</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->


        <!-- Service Start -->
            <div class="container">
                
                <div class="col-md-12 bg-dark">
                    <div class="p-5 wow fadeInUp" data-wow-delay="0.2s">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">Inscrivez-vous</h5>
                        <h1 class="text-white mb-4">S'inscrire pour un nouvel utilisateur</h1>
                        <?php if ($error !== '') : ?>
                            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <form class="col-md-12" method="POST" action="register.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="row g-3">
                                <div class="">
                                    <div class="form-floating">
                                        <input name="username" type="text" class="form-control" id="name" placeholder="Votre nom" maxlength="200" autocomplete="username" required>
                                        <label for="name">Nom D'utilisateur</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="form-floating">
                                        <input name="email" type="email" class="form-control" id="email" placeholder="Votre e-mail" maxlength="200" autocomplete="email" required>
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="form-floating">
                                        <input name="password" type="password" class="form-control" id="password" placeholder="Mot de passe" minlength="8" autocomplete="new-password" required>
                                        <label for="password">Mot de passe</label>
                                    </div>
                                </div>
                               
                               
                               
                                <div class="col-md-12">
                                    <button name="submit" class="btn btn-primary w-100 py-3" type="submit">s'inscrire</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <!-- Service End -->
        

<?php require "../includes/footer.php"; ?>  