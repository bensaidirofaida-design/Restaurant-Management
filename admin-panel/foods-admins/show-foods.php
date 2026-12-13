<?php require "../../config/config.php"; ?>
<?php require "../../libs/App.php"; ?>
<?php require "../layouts/header.php"; ?>
<?php 


    $query = "SELECT * FROM foods";
    $app = new App;
    $app->validateSessionAdminInside();

    $foods = $app->selectAll($query);

?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h1 class="h4 mb-4 d-inline">Plats</h1>
              <a href="create-foods.php" class="btn btn-primary mb-4 float-right">Ajouter un plat</a>

              <div class="table-responsive"><table class="table align-middle">
                <thead>
                  <tr>
                  <th scope="col">#</th>
                  <th scope="col">nom</th>
                  <th scope="col">image</th>
                  <th scope="col">prix</th>
                  <th scope="col">supprimer</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($foods as $food) : ?>
                    <tr>
                      <th scope="row"><?php echo (int) $food->id; ?></th>
                      <td><?php echo htmlspecialchars($food->name, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><img class="admin-food-thumbnail" src="foods-images/<?php echo rawurlencode($food->image); ?>" alt="<?php echo htmlspecialchars($food->name, ENT_QUOTES, 'UTF-8'); ?>" /></td>
                      <td>DA <?php echo number_format((float) $food->price, 2, ',', ' '); ?></td>
                      <td>
                        <form method="POST" action="delete-foods.php">
                          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                          <input type="hidden" name="id" value="<?php echo (int) $food->id; ?>">
                          <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table></div>
            </div>
          </div>
        </div>
      </div>


<?php require "../layouts/footer.php"; ?>
