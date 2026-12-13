<?php 

    $app = new App;
    $app->startingSession();

?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Restoran — Cuisine généreuse & service convivial</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="<?php echo APPURL; ?>/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?php echo APPURL; ?>/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?php echo APPURL; ?>/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="<?php echo APPURL; ?>/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo APPURL; ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?php echo APPURL; ?>/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="<?php echo APPURL; ?>" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><i class="fa fa-utensils me-3"></i>Restaurant</h1>
                    <!-- <img src="img/logo.png" alt="Logo"> -->
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav ms-auto py-0 pe-4">
                        <li class="nav-item"><a href="<?php echo APPURL; ?>" class="nav-link">Accueil</a></li>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/about.php" class="nav-link">À propos</a></li>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/service.php" class="nav-link">Services</a></li>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/contact.php" class="nav-link">Contact</a></li>
                        <?php if(isset($_SESSION['user_id'])) : ?>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/booking.php" class="nav-link">Réserver</a></li>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/food/cart.php" class="nav-link"><i class="fas fa-shopping-cart" aria-hidden="true"></i> Panier</a></li>
                        <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                   <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="<?php echo APPURL; ?>/users/bookings.php">Reservation</a></li>
                                    <li><a class="dropdown-item" href="<?php echo APPURL; ?>/users/orders.php">Commandes</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo APPURL; ?>/auth/logout.php">Déconnexion</a></li>
                                </ul>
                        </li>
                        <?php else : ?>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/auth/login.php" class="nav-link">Connexion</a></li>
                        <li class="nav-item"><a href="<?php echo APPURL; ?>/auth/register.php" class="nav-link">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                   
                </div>
            </nav>
            <?php if (!empty($_SESSION['flash'])) : ?>
                <div class="container mt-3">
                    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['type'], ENT_QUOTES, 'UTF-8'); ?>" role="status">
                        <?php echo htmlspecialchars($_SESSION['flash']['message'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>