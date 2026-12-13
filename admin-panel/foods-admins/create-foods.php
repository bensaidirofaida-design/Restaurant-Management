<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$app->validateSessionAdminInside();

$error = '';
if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $description = trim($_POST['description'] ?? '');
    $mealId = filter_var($_POST['meal_id'] ?? null, FILTER_VALIDATE_INT);
    $upload = $_FILES['image'] ?? null;
    $allowedMeals = [1, 2, 3];
    $imageName = '';
    $imagePath = '';

    if (!$app->validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Rechargez la page puis réessayez.';
    } elseif ($name === '' || strlen($name) > 200 || $price === false || $price <= 0
        || $description === '' || !in_array($mealId, $allowedMeals, true)) {
        $error = 'Vérifiez le nom, le prix, la description et la catégorie du plat.';
    } elseif (!$upload || $upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
        $error = 'Sélectionnez une image de moins de 5 Mo.';
    } else {
        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($upload['tmp_name']);
        $allowedImages = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedImages[$mimeType]) || getimagesize($upload['tmp_name']) === false) {
            $error = 'Formats acceptés : JPEG, PNG et WebP.';
        } else {
            $imageName = bin2hex(random_bytes(16)) . '.' . $allowedImages[$mimeType];
            $imagePath = __DIR__ . '/foods-images/' . $imageName;

            if (!move_uploaded_file($upload['tmp_name'], $imagePath)) {
                $error = 'Impossible d’enregistrer l’image. Vérifiez les permissions du dossier.';
            } else {
                try {
                    $app->register(
                        'INSERT INTO foods (name, price, description, meal_id, image)
                         VALUES (:name, :price, :description, :meal_id, :image)',
                        [
                            ':name' => $name,
                            ':price' => $price,
                            ':description' => $description,
                            ':meal_id' => $mealId,
                            ':image' => $imageName,
                        ],
                        'show-foods.php'
                    );
                } catch (PDOException $exception) {
                    if (is_file($imagePath)) {
                        unlink($imagePath);
                    }
                    error_log('Food creation database error: ' . $exception->getMessage());
                    $error = 'Le plat n’a pas pu être enregistré. Veuillez réessayer.';
                }
            }
        }
    }
}

require "../layouts/header.php";
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Ajouter un plat</h1>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST" action="create-foods.php" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-group mb-3">
                        <label for="name">Nom</label>
                        <input type="text" name="name" id="name" class="form-control" maxlength="200" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="price">Prix (DA)</label>
                        <input type="number" name="price" id="price" class="form-control" min="0.01" step="0.01" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="image">Image (JPEG, PNG ou WebP, 5 Mo max.)</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="form-group mb-4">
                        <label for="meal_id">Catégorie</label>
                        <select name="meal_id" id="meal_id" class="form-control" required>
                            <option value="">Choisir une catégorie</option>
                            <option value="1">Petit-déjeuner</option>
                            <option value="2">Déjeuner</option>
                            <option value="3">Dîner</option>
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Enregistrer le plat</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require "../layouts/footer.php"; ?>
