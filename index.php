<?php require "config/config.php"; ?>
<?php require "libs/App.php"; ?>
<?php require "includes/header.php"; ?>
<?php 


    $query = "SELECT * FROM foods WHERE meal_id=1";
    $app = new App;
    $meals_1 = $app->selectAll($query);


    $query = "SELECT * FROM foods WHERE meal_id=2";
    $app = new App;
    $meals_2 = $app->selectAll($query);

    $query = "SELECT * FROM foods WHERE meal_id=3";
    $app = new App;
    $meals_3 = $app->selectAll($query);


    $query = "SELECT * FROM reviews";
    $app = new App;
    $reviews = $app->selectAll($query);
?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container my-5 py-5">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 text-center text-lg-start">
                            <h1 class="display-3 text-white animated slideInLeft">Profitez de notre<br>délicieux repas</h1>
                            <p class="text-white animated slideInLeft mb-4 pb-2">nous vous invitons à savourer des plats délicieux dans une ambiance chaleureuse et élégante. Que ce soit pour un dîner en famille, un repas romantique ou une sortie entre amis, notre menu varié saura satisfaire toutes vos envies.</p>
                            <a href="<?php echo APPURL; ?>/booking.php" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Réserver une table</a>
                        </div>
                        <div class="col-lg-6 text-center text-lg-end overflow-hidden">
                            <img class="img-fluid" src="img/hero.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->


        <!-- Service Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-user-tie text-primary mb-4"></i>
                                <h5>Maîtres cuisiniers</h5>
                                <p>Nos chefs talentueux préparent chaque plat avec passion et savoir-faire pour vous offrir une expérience culinaire exceptionnelle.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-utensils text-primary mb-4"></i>
                                <h5>Nourriture de qualité</h5>
                                <p>Des ingrédients frais et soigneusement sélectionnés pour des plats savoureux et équilibrés, faits avec amour.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-cart-plus text-primary mb-4"></i>
                                <h5>Commande en ligne</h5>
                                <p>Commandez facilement depuis chez vous en quelques clics et profitez de nos délicieux repas sans attendre.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-headset text-primary mb-4"></i>
                                <h5>Service 24h/24 et 7j/7</h5>
                                <p>Notre équipe est disponible à tout moment pour vous offrir un service rapide, efficace et de qualité.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="row g-3">
                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="img/about-1.jpg">
                            </div>
                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.3s" src="img/about-2.jpg" style="margin-top: 25%;">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.5s" src="img/about-3.jpg">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.7s" src="img/about-4.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">à propos de nous</h5>
                        <h1 class="mb-4">Bienvenue à <i class="fa fa-utensils text-primary me-2"></i>Restoran</h1>
                        <p class="mb-4">Découvrez une expérience culinaire unique où tradition et innovation se rencontrent. Nous sélectionnons les meilleurs ingrédients pour offrir des plats savoureux qui raviront vos papilles.</p>
                        <p class="mb-4">Chaque bouchée est une invitation à un voyage gustatif, préparé avec passion par nos chefs expérimentés. Profitez d’un cadre chaleureux et convivial pour partager des moments inoubliables autour d’une table exquise.</p>
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">15</h1>
                                    <div class="ps-4">
                                        <p class="mb-0">Des années de</p>
                                        <h6 class="text-uppercase mb-0">Expérience</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">50</h1>
                                    <div class="ps-4">
                                        <p class="mb-0">Populaire</p>
                                        <h6 class="text-uppercase mb-0">Maîtres cuisiniers</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a class="btn btn-primary py-3 px-5 mt-2" href="">En savoir plus</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


        <!-- Menu Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Menu alimentaire</h5>
                    <h1 class="mb-5">La plupart des articles</h1>
                </div>
                <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.1s">
                    <ul class="nav nav-pills d-inline-flex justify-content-center border-bottom mb-5">
                        <li class="nav-item">
                            <a class="d-flex align-items-center text-start mx-3 ms-0 pb-3 active" data-bs-toggle="pill" href="#tab-1">
                                <i class="fa fa-coffee fa-2x text-primary"></i>
                                <div class="ps-3">
                                    <small class="text-body">Populaire</small>
                                    <h6 class="mt-n1 mb-0">Petit déjeuner</h6>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-flex align-items-center text-start mx-3 pb-3" data-bs-toggle="pill" href="#tab-2">
                                <i class="fa fa-hamburger fa-2x text-primary"></i>
                                <div class="ps-3">
                                    <small class="text-body">spécial</small>
                                    <h6 class="mt-n1 mb-0">Déjeuner</h6>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-flex align-items-center text-start mx-3 me-0 pb-3" data-bs-toggle="pill" href="#tab-3">
                                <i class="fa fa-utensils fa-2x text-primary"></i>
                                <div class="ps-3">
                                    <small class="text-body">charmant</small>
                                    <h6 class="mt-n1 mb-0">Dîner</h6>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div id="tab-1" class="tab-pane fade show p-0 active">
                            <div class="row g-4">
                                <?php foreach($meals_1 as $meal_1) : ?>
                                    <div class="col-lg-6">
                                        <div class="d-flex align-items-center">
                                            <img class="flex-shrink-0 img-fluid rounded" src="<?php echo APPIMAGES; ?>/<?php echo rawurlencode($meal_1->image); ?>" alt="<?php echo htmlspecialchars($meal_1->name, ENT_QUOTES, 'UTF-8'); ?>" style="width: 80px;">
                                            <div class="w-100 d-flex flex-column text-start ps-4">
                                                <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                    <span><?php echo htmlspecialchars($meal_1->name, ENT_QUOTES, 'UTF-8'); ?></span>
                                                    <span class="text-primary"><?php echo number_format((float) $meal_1->price, 2, ',', ' '); ?> DA</span>
                                                </h5>
                                                <small class="fst-italic"><?php echo htmlspecialchars($meal_1->description, ENT_QUOTES, 'UTF-8'); ?></small>
                                                <a href="<?php echo APPURL; ?>/food/add-cart.php?id=<?php echo (int) $meal_1->id; ?>" class="btn btn-primary py-2 top-0 end-0 mt-2 me-2">Voir</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                             
                            </div>
                        </div>
                        <div id="tab-2" class="tab-pane fade show p-0">
                            <div class="row g-4">
                            <?php foreach($meals_2 as $meal_2) : ?>

                                <div class="col-lg-6">
                                        <div class="d-flex align-items-center">
                                                <img class="flex-shrink-0 img-fluid rounded" src="<?php echo APPIMAGES; ?>/<?php echo rawurlencode($meal_2->image); ?>" alt="<?php echo htmlspecialchars($meal_2->name, ENT_QUOTES, 'UTF-8'); ?>" style="width: 80px;">
                                                <div class="w-100 d-flex flex-column text-start ps-4">
                                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                        <span><?php echo htmlspecialchars($meal_2->name, ENT_QUOTES, 'UTF-8'); ?></span>
                                                        <span class="text-primary"><?php echo number_format((float) $meal_2->price, 2, ',', ' '); ?> DA</span>
                                                    </h5>
                                                    <small class="fst-italic"><?php echo htmlspecialchars($meal_2->description, ENT_QUOTES, 'UTF-8'); ?></small>
                                                    <a href="<?php echo APPURL; ?>/food/add-cart.php?id=<?php echo (int) $meal_2->id; ?>" class="btn btn-primary py-2 top-0 end-0 mt-2 me-2">Voir</a>
                                                </div>
                                        </div>
                                </div>
                                <?php endforeach; ?>
                            </div>    
                        </div>
                        <div id="tab-3" class="tab-pane fade show p-0">
                            <div class="row g-4">
                                <?php foreach($meals_3 as $meal_3) : ?>

                                        <div class="col-lg-6">
                                                <div class="d-flex align-items-center">
                                                        <img class="flex-shrink-0 img-fluid rounded" src="<?php echo APPIMAGES; ?>/<?php echo rawurlencode($meal_3->image); ?>" alt="<?php echo htmlspecialchars($meal_3->name, ENT_QUOTES, 'UTF-8'); ?>" style="width: 80px;">
                                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                                <span><?php echo htmlspecialchars($meal_3->name, ENT_QUOTES, 'UTF-8'); ?></span>
                                                                <span class="text-primary">DA <?php echo number_format((float) $meal_3->price, 2, ',', ' '); ?></span>
                                                            </h5>
                                                            <small class="fst-italic"><?php echo htmlspecialchars($meal_3->description, ENT_QUOTES, 'UTF-8'); ?></small>
                                                            <a href="<?php echo APPURL; ?>/food/add-cart.php?id=<?php echo (int) $meal_3->id; ?>" class="btn btn-primary py-2 top-0 end-0 mt-2 me-2">Voir</a>
                                                        </div>
                                                </div>
                                        </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Menu End -->


        <!-- Reservation Start -->
        <div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="video">
                        <button type="button" class="btn-play" data-bs-toggle="modal" data-src="video/video1.mp4" data-bs-target="#videoModal">
                            <span></span>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 bg-dark d-flex align-items-center">
                    <div class="p-5 wow fadeInUp" data-wow-delay="0.2s">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">Réservation</h5>
                        <h1 class="text-white mb-4">Réservez une table en ligne</h1>
                        <form method="POST" action="booking-table.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input name="name" type="text" class="form-control" id="name" placeholder="Your Name">
                                        <label for="name">Votre nom</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input name="email" type="email" class="form-control" id="email" placeholder="Your Email">
                                        <label for="email">Votre e-mail</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating date" id="date3" data-target-input="nearest">
                                        <input name="date_booking" type="datetime-local" class="form-control" id="datetime" min="<?php echo date('Y-m-d\TH:i'); ?>" required>
                                        <label for="datetime">Date et heure</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="num_people" class="form-select" id="select1">
                                          <option value="1">1</option>
                                          <option value="2">2</option>
                                          <option value="3">3</option>
                                          <option value="4">4</option>
                                        </select>
                                        <label for="select1">Nombre de personnes</label>
                                      </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="special_request" class="form-control" placeholder="Special Request" id="message" style="height: 100px"></textarea>
                                        <label for="message">Demande spéciale</label>
                                    </div>
                                </div>
                                <?php if(isset($_SESSION['user_id'])) : ?>
                                    <div class="col-12">
                                        <button name="submit" class="btn btn-primary w-100 py-3" type="submit">Réservez maintenant</button>
                                    </div>
                                <?php else : ?>
                                    <p>connectez-vous pour réserver une table</p>
                                <?php endif; ?>        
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
                        <h5 class="modal-title" id="exampleModalLabel">🤩</h5>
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


        <!-- Team Start -->
        <div class="container-xxl pt-5 pb-3">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Membres de l'équipe</h5>
                    <h1 class="mb-5">Nos maîtres cuisiniers</h1>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="img/team-1.jpg" alt="">
                            </div>
                            <h5 class="mb-0">Ali</h5>
                            <small>Chef</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="img/team-3.jpg" alt="">
                            </div>
                            <h5 class="mb-0">Anes</h5>
                            <small>Sous chef</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="img/team-4.jpg" alt="">
                            </div>
                            <h5 class="mb-0">Salah</h5>
                            <small>Head chef</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Team End -->


        <!-- Testimonial Start -->
        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="text-center">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Testimonial</h5>
                    <h1 class="mb-5">Nous Clients Dits!!!</h1>
                </div>
                <div class="owl-carousel testimonial-carousel">
                    <?php foreach($reviews as $review) : ?>
                    <div class="testimonial-item bg-transparent border rounded p-4">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <p>
                            <?php echo nl2br(htmlspecialchars($review->review, ENT_QUOTES, 'UTF-8')); ?>
                        </p>
                        <div class="d-flex align-items-center">
                            <!-- <img class="img-fluid flex-shrink-0 rounded-circle" src="img/testimonial-1.jpg" style="width: 50px; height: 50px;"> -->
                            <div class="ps-3">
                                <h5 class="mb-1"><?php echo htmlspecialchars($review->username, ENT_QUOTES, 'UTF-8'); ?></h5>
                                <small>Profession</small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->
        

 <?php require "includes/footer.php"; ?>    