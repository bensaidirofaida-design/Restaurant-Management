<?php require "../config/config.php"; ?>
<?php require "../libs/App.php"; ?>
<?php 

    $app = new App;
    $app->startingSession();
    $app->requireUser();
    $confirmedBooking = $app->selectOne(
        "SELECT id FROM bookings WHERE user_id = :user_id AND status = 'Confirmed' LIMIT 1",
        [':user_id' => $_SESSION['user_id']]
    );
    if (!$confirmedBooking) {
        header('Location: ' . APPURL . '/users/bookings.php');
        exit;
    }
    $error = '';

    if(isset($_POST['submit'])) {

        $review = trim($_POST['review'] ?? '');
        $username = $_SESSION['username'];
       
        if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
            $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
        } elseif ($review === '' || strlen($review) > 5000) {
            $error = 'Votre avis doit contenir entre 1 et 5 000 caractères.';
        } else {
            $query = "INSERT INTO reviews (review, username) VALUES (:review, :username)";
            $arr = [
                ":review" => $review,
                ":username" => $username,
            ];

            $app->insert($query, $arr);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Merci pour votre avis.'];
            header('Location: ' . APPURL . '/users/review.php');
            exit;
        }

    }



?>
<?php require "../includes/header.php"; ?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Écrire un avis</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="../index.php">Acceuil</a></li>
                            <li class="breadcrumb-item"><a href="#">Écrire un avis</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->


        <!-- Reservation Start -->
        <div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="video">
                        <button type="button" class="btn-play" data-bs-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-bs-target="#videoModal">
                            <span></span>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 bg-dark d-flex align-items-center">
                    <div class="p-5 wow fadeInUp" data-wow-delay="0.2s">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">Votre expérience</h5>
                        <h1 class="text-white mb-4">Partagez votre avis</h1>
                        <?php if ($error !== '') : ?>
                            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <form method="POST" action="review.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="row g-3">
                               
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="review" class="form-control" placeholder="Votre avis" id="message" maxlength="5000" style="height: 100px" required></textarea>
                                        <label for="message">Votre avis</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button name="submit" class="btn btn-primary w-100 py-3" type="submit">Soumettre un avis</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Youtube Video</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- 16:9 aspect ratio -->
                        <div class="ratio ratio-16x9">
                            <iframe class="embed-responsive-item" src="" id="video" allowfullscreen allowscriptaccess="always"
                                allow="autoplay"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Reservation Start -->
        

<?php require "../includes/footer.php"; ?>
