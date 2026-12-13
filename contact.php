<?php require "config/config.php"; ?>
<?php require "libs/App.php"; ?>

<?php
$successMessage = '';
$errorMessage = '';
$app = new App();
$app->startingSession();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $errorMessage = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif ($name === '' || strlen($name) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || $subject === '' || strlen($subject) > 200 || $message === '' || strlen($message) > 10000) {
        $errorMessage = 'Veuillez vérifier les champs du formulaire et saisir une adresse e-mail valide.';
    } else {
        $query = "INSERT INTO contact (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
        $params = [
            ':name' => $name,
            ':email' => $email,
            ':subject' => $subject,
            ':message' => $message
        ];

        try {
            $app->insert($query, $params);
        $successMessage = 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.';
        } catch (PDOException $exception) {
            error_log('Contact form database error: ' . $exception->getMessage());
            $errorMessage = 'Votre message n’a pas pu être envoyé. Veuillez réessayer plus tard.';
        }
    }
}
?>
<?php require "includes/header.php"; ?>

<div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Contact</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h5 class="section-title ff-secondary text-center text-primary fw-normal">Contact Us</h5>
            <h1 class="mb-5">Échangeons sur votre projet</h1>
        </div>
        <div class="row g-4">
            <div class="col-12">
                <div class="row gy-4">
                    <div class="col-md-4">
                        <h5 class="section-title ff-secondary fw-normal text-start text-primary">Réservations</h5>
                        <p><i class="fa fa-envelope-open text-primary me-2"></i>book@example.com</p>
                    </div>
                    <div class="col-md-4">
                        <h5 class="section-title ff-secondary fw-normal text-start text-primary">Informations</h5>
                        <p><i class="fa fa-envelope-open text-primary me-2"></i>info@example.com</p>
                    </div>
                    <div class="col-md-4">
                        <h5 class="section-title ff-secondary fw-normal text-start text-primary">Assistance</h5>
                        <p><i class="fa fa-envelope-open text-primary me-2"></i>tech@example.com</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 wow fadeIn" data-wow-delay="0.1s">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13242.061010212738!2d-0.629983!3d35.2105876!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd7f0030b5f78f73%3A0x24600b519acfdc29!2z2YXYp9mB2Kkg2KfZhNiq2YbYr9in2Kog2KfZhNiv2YrYqQ!5e0!3m2!1sar!2sdz!4v1714677362570!5m2!1sar!2sdz"
                  width="500"
                  height="450"
                  style="border:0;"
                  allowfullscreen=""
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <div class="col-md-6">
                <div class="wow fadeInUp" data-wow-delay="0.2s">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Votre nom" maxlength="200" required>
                                    <label for="name">Votre nom</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Votre e-mail" maxlength="200" required>
                                    <label for="email">Votre e-mail</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="subject" class="form-control" id="subject" placeholder="Sujet" maxlength="200" required>
                                    <label for="subject">Sujet</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" name="message" placeholder="Votre message" id="message" maxlength="10000" style="height: 150px" required></textarea>
                                    <label for="message">Votre message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Envoyer le message</button>
                                <?php if ($successMessage !== ''): ?>
                                    <div class="alert alert-success mt-3" role="status"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>
                                <?php if ($errorMessage !== ''): ?>
                                    <div class="alert alert-danger mt-3" role="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<?php require "includes/footer.php"; ?>
