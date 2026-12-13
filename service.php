<?php
require "config/config.php";
require "libs/App.php";
require "includes/header.php";
?>

<section class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Nos services</h1>
        <nav aria-label="Fil d’Ariane">
            <ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="<?php echo APPURL; ?>">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>
</section>

<main class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-title ff-secondary text-primary">Notre savoir-faire</p>
            <h2>Une expérience pensée pour vous</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-sm-6">
                <article class="service-item h-100 rounded pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-user-tie text-primary mb-4" aria-hidden="true"></i>
                        <h3 class="h5">Une cuisine de chef</h3>
                        <p>Des plats préparés avec soin par une équipe passionnée et attentive aux détails.</p>
                    </div>
                </article>
            </div>
            <div class="col-lg-3 col-sm-6">
                <article class="service-item h-100 rounded pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-utensils text-primary mb-4" aria-hidden="true"></i>
                        <h3 class="h5">Des produits sélectionnés</h3>
                        <p>Des ingrédients frais et choisis pour leur qualité, leur goût et leur saisonnalité.</p>
                    </div>
                </article>
            </div>
            <div class="col-lg-3 col-sm-6">
                <article class="service-item h-100 rounded pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-cart-plus text-primary mb-4" aria-hidden="true"></i>
                        <h3 class="h5">Commande en ligne</h3>
                        <p>Composez votre commande simplement et choisissez le règlement à la livraison.</p>
                    </div>
                </article>
            </div>
            <div class="col-lg-3 col-sm-6">
                <article class="service-item h-100 rounded pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-headset text-primary mb-4" aria-hidden="true"></i>
                        <h3 class="h5">Un accueil attentionné</h3>
                        <p>Notre équipe vous accompagne pour vos réservations et répond à vos questions.</p>
                    </div>
                </article>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="<?php echo APPURL; ?>/booking.php" class="btn btn-primary px-4 py-3">Réserver une table</a>
        </div>
    </div>
</main>

<?php require "includes/footer.php"; ?>
