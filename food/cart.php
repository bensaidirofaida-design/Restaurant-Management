<?php
require "../config/config.php";
require "../libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

$cartItems = $app->selectAll(
    'SELECT * FROM cart WHERE user_id = :user_id ORDER BY id DESC',
    [':user_id' => $_SESSION['user_id']]
);
$total = 0;
foreach ($cartItems as $cartItem) {
    $total += (float) $cartItem->price * (int) $cartItem->quantity;
}

require "../includes/header.php";
?>

<div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Mon panier</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="../index.php">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Panier</li>
            </ol>
        </nav>
    </div>
</div>
</div>

<main class="container py-4">
    <?php if (count($cartItems) > 0) : ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Article</th>
                        <th scope="col">Prix unitaire</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">Sous-total</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $cartItem) : ?>
                        <?php $lineTotal = (float) $cartItem->price * (int) $cartItem->quantity; ?>
                        <tr>
                            <th scope="row">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?php echo APPIMAGES . '/' . rawurlencode($cartItem->image); ?>" alt="" width="56" height="56" class="rounded object-fit-cover">
                                    <span><?php echo htmlspecialchars($cartItem->name, ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </th>
                            <td>DA <?php echo number_format((float) $cartItem->price, 2, ',', ' '); ?></td>
                            <td><?php echo (int) $cartItem->quantity; ?></td>
                            <td>DA <?php echo number_format($lineTotal, 2, ',', ' '); ?></td>
                            <td>
                                <form method="POST" action="delete-item.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int) $cartItem->id; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Retirer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 border-top pt-4">
            <form method="POST" action="delete-cart.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit" class="btn btn-outline-secondary">Vider le panier</button>
            </form>
            <div class="text-sm-end">
                <p class="h4 mb-3">Total : DA <?php echo number_format($total, 2, ',', ' '); ?></p>
                <a href="checkout.php" class="btn btn-primary px-4 py-2">Continuer vers la commande</a>
            </div>
        </div>
    <?php else : ?>
        <div class="alert alert-info">Votre panier est vide. Parcourez le menu pour découvrir nos plats.</div>
        <a href="../index.php#menu" class="btn btn-primary">Voir le menu</a>
    <?php endif; ?>
</main>

<?php require "../includes/footer.php"; ?>
