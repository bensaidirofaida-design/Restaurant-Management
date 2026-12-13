<?php require "../../config/config.php"; ?>
<?php require "../../libs/App.php"; ?>
<?php 


    $app = new App;
    $app->startingSession();
    $app->validateSessionAdmin();
    $error = '';

    if(isset($_POST['submit'])) {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $query = "SELECT * FROM admins WHERE email = :email LIMIT 1";
        $data = [
            "email" =>  $email,
            "password" =>  $password,
        ];

        $path = ADMINURL;

        if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$app->login($query, $data, $path, true)) {
            $error = 'Adresse e-mail ou mot de passe invalide.';
        }

    }



?>
<?php require "../layouts/header.php"; ?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mt-5">Connexion</h5>
              <?php if ($error !== '') : ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
              <?php endif; ?>
              <form method="POST" class="p-auto" action="login-admins.php">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                  <!-- Email input -->
                  <div class="form-outline mb-4">
                    <input type="email" name="email" id="form2Example1" class="form-control" placeholder="Email" />
                   
                  </div>

                  
                  <!-- Password input -->
                  <div class="form-outline mb-4">
                    <input type="password" name="password" id="form2Example2" placeholder="Mot de passe" class="form-control" autocomplete="current-password" required />
                    
                  </div>



                  <!-- Submit button -->
                  <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">Connexion</button>

                 
                </form>

            </div>
       </div>
<?php require "../layouts/footer.php"; ?>
     