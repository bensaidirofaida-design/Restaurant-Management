<?php
require "../config/config.php";
require "../libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

$error = '';
if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $town = trim($_POST['town'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $zipcode = trim($_POST['zipcode'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $allowedTowns = ['Sidi Bel Abbes', 'Oran', 'Alger'];

    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif ($name === '' || strlen($name) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !in_array($town, $allowedTowns, true) || $country === '' || strlen($country) > 200
        || !preg_match('/^[0-9A-Za-z -]{2,20}$/', $zipcode)
        || !preg_match('/^\+?[0-9 ()-]{7,30}$/', $phoneNumber)
        || $address === '' || strlen($address) > 2000) {
        $error = 'Vérifiez les coordonnées et l’adresse de livraison.';
    } else {
        $app->link->beginTransaction();
        try {
            $cartItems = $app->selectAll(
                'SELECT price, quantity FROM cart WHERE user_id = :user_id FOR UPDATE',
                [':user_id' => $_SESSION['user_id']]
            );
            if (count($cartItems) === 0) {
                $app->link->rollBack();
                $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Votre panier est vide.'];
                header('Location: ' . APPURL . '/food/cart.php');
                exit;
            }

            $totalPrice = 0;
            foreach ($cartItems as $cartItem) {
                $totalPrice += (float) $cartItem->price * (int) $cartItem->quantity;
            }
            $totalPrice = round($totalPrice, 2);

            $orderId = $app->insert(
                'INSERT INTO orders (name, email, town, country, zipcode, phone_number, address, total_price, user_id)
                 VALUES (:name, :email, :town, :country, :zipcode, :phone_number, :address, :total_price, :user_id)',
                [
                    ':name' => $name,
                    ':email' => $email,
                    ':town' => $town,
                    ':country' => $country,
                    ':zipcode' => $zipcode,
                    ':phone_number' => $phoneNumber,
                    ':address' => $address,
                    ':total_price' => $totalPrice,
                    ':user_id' => $_SESSION['user_id'],
                ]
            );
            $deleteCart = $app->link->prepare('DELETE FROM cart WHERE user_id = :user_id');
            $deleteCart->execute([':user_id' => $_SESSION['user_id']]);
            $app->link->commit();

            $_SESSION['order_id'] = $orderId;
            header('Location: ' . APPURL . '/food/pay.php');
            exit;
        } catch (PDOException $exception) {
            if ($app->link->inTransaction()) {
                $app->link->rollBack();
            }
            error_log('Checkout database error: ' . $exception->getMessage());
            $error = 'La commande n’a pas pu être enregistrée. Veuillez réessayer.';
        }
    }
}

$cartSummary = $app->selectOne(
    'SELECT COUNT(*) AS item_count, COALESCE(SUM(price * quantity), 0) AS total
     FROM cart WHERE user_id = :user_id',
    [':user_id' => $_SESSION['user_id']]
);
if ((int) $cartSummary->item_count === 0) {
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Votre panier est vide.'];
    header('Location: ' . APPURL . '/food/cart.php');
    exit;
}

require "../includes/header.php";
?>

<div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Finaliser la commande</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="../index.php">Accueil</a></li>
                <li class="breadcrumb-item"><a href="cart.php">Panier</a></li>
                <li class="breadcrumb-item active" aria-current="page">Livraison</li>
            </ol>
        </nav>
    </div>
</div>
</div>

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="checkout-panel p-4 p-md-5">
                <h2 class="h3 mb-4">Adresse de livraison</h2>
                <p class="border-bottom pb-3 mb-4">Total de la commande : <strong>DA <?php echo number_format((float) $cartSummary->total, 2, ',', ' '); ?></strong> — règlement à la livraison.</p>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST" action="checkout.php">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom complet</label>
                            <input name="name" type="text" class="form-control" id="name" maxlength="200" autocomplete="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input name="email" type="email" class="form-control" id="email" maxlength="200" autocomplete="email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="town" class="form-label">Ville</label>
                            <select name="town" class="form-select" id="town" required>
                                <option value="">Choisir une ville</option>
                                <option value="Sidi Bel Abbes">Sidi Bel Abbes</option>
                                <option value="Oran">Oran</option>
                                <option value="Alger">Alger</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="country" class="form-label">Pays</label>
                            <input name="country" type="text" class="form-control" id="country" maxlength="200" autocomplete="country-name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="zipcode" class="form-label">Code postal</label>
                            <input name="zipcode" type="text" class="form-control" id="zipcode" maxlength="20" autocomplete="postal-code" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone_number" class="form-label">Téléphone</label>
                            <input name="phone_number" type="tel" class="form-control" id="phone_number" maxlength="30" autocomplete="tel" required>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Adresse complète</label>
                            <textarea name="address" class="form-control" id="address" rows="4" maxlength="2000" autocomplete="street-address" required></textarea>
                        </div>
                        <div class="col-12">
                            <button name="submit" class="btn btn-primary w-100 py-3" type="submit">Confirmer la commande</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require "../includes/footer.php"; ?>
