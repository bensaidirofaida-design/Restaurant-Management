<?php
require "../config/config.php";
require "../libs/App.php";

$app = new App();
$app->startingSession();
$app->requireUser();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: ' . APPURL . '/404.php');
    exit;
}

$one = $app->selectOne('SELECT * FROM foods WHERE id = :id', [':id' => $id]);
if (!$one) {
    header('Location: ' . APPURL . '/404.php');
    exit;
}

$error = '';
if (isset($_POST['submit'])) {
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif ($quantity === false || $quantity < 1 || $quantity > 99) {
        $error = 'Choisissez une quantité comprise entre 1 et 99.';
    } else {
        $userId = $_SESSION['user_id'];
        $existing = $app->selectOne(
            'SELECT id, quantity FROM cart WHERE item_id = :item_id AND user_id = :user_id',
            [':item_id' => $id, ':user_id' => $userId]
        );

        if ($existing && $existing->quantity + $quantity > 99) {
            $error = 'La quantité totale d’un même article ne peut pas dépasser 99.';
        } elseif ($existing) {
            $statement = $app->link->prepare(
                'UPDATE cart SET quantity = quantity + :quantity WHERE id = :id AND user_id = :user_id'
            );
            $statement->execute([
                ':quantity' => $quantity,
                ':id' => $existing->id,
                ':user_id' => $userId,
            ]);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'La quantité a été mise à jour dans votre panier.'];
            header('Location: ' . APPURL . '/food/cart.php');
            exit;
        } else {
            $app->insert(
                'INSERT INTO cart (item_id, name, price, image, user_id, quantity)
                 VALUES (:item_id, :name, :price, :image, :user_id, :quantity)',
                [
                    ':item_id' => $one->id,
                    ':name' => $one->name,
                    ':price' => $one->price,
                    ':image' => $one->image,
                    ':user_id' => $userId,
                    ':quantity' => $quantity,
                ]
            );
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Article ajouté au panier.'];
            header('Location: ' . APPURL . '/food/cart.php');
            exit;
        }
    }
}

require "../includes/header.php";
?>

<div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown"><?php echo htmlspecialchars($one->name, ENT_QUOTES, 'UTF-8'); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center text-uppercase">
                <li class="breadcrumb-item"><a href="../index.php">Accueil</a></li>
                <li class="breadcrumb-item"><a href="cart.php">Panier</a></li>
            </ol>
        </nav>
    </div>
</div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <img class="img-fluid rounded w-100" src="<?php echo APPIMAGES . '/' . rawurlencode($one->image); ?>" alt="<?php echo htmlspecialchars($one->name, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-lg-6">
                <h1 class="mb-4"><?php echo htmlspecialchars($one->name, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="mb-4"><?php echo nl2br(htmlspecialchars($one->description, ENT_QUOTES, 'UTF-8')); ?></p>
                <h3 class="mb-4">Prix : DA <?php echo number_format((float) $one->price, 2, ',', ' '); ?></h3>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST" action="add-cart.php?id=<?php echo (int) $one->id; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <label for="quantity" class="form-label">Quantité</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="99" class="form-control w-25 mb-3" required>
                    <button name="submit" type="submit" class="btn btn-primary py-3 px-5 mt-2">Ajouter au panier</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require "../includes/footer.php"; ?>
