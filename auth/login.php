<?php require "../config/config.php"; ?>
<?php require "../libs/App.php"; ?>
<?php 


    $app = new App;
    $app->startingSession();
    $app->validateSession();
    $error = '';

    if(isset($_POST['submit'])) {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $data = [
            "email" =>  $email,
            "password" =>  $password,
        ];

        $path = APPURL;

        if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$app->login($query, $data, $path)) {
            $error = 'Adresse e-mail ou mot de passe invalide.';
        }

    }



?>
<?php require "../includes/header.php"; ?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Connexion</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="../index.php">Accueil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Connexion</li>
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
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">Espace client</h5>
                        <h1 class="text-white mb-4">Connexion</h1>
                        <?php if ($error !== '') : ?>
                            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <form class="col-md-12" method="POST" action="login.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="row g-3">
                               
                                <div class="">
                                    <div class="form-floating">
                                        <input name="email" type="email" class="form-control" id="email" placeholder="Votre e-mail" autocomplete="email" required>
                                        <label for="email">Votre e-mail</label>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="form-floating">
                                        <input name="password" type="password" class="form-control" id="password" placeholder="Mot de passe" autocomplete="current-password" required>
                                        <label for="password">Mot de passe</label>
                                    </div>
                                </div>
                               
                               
                               
                                <div class="col-md-12">
                                    <button name="submit" class="btn btn-primary w-100 py-3" type="submit">Login</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <!-- Service End -->
        

<?php require "../includes/footer.php"; ?>
     