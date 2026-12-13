<?php require "../../config/config.php"; ?>
<?php require "../../libs/App.php"; ?>
<?php require "../layouts/header.php"; ?>
<?php 


    $query = "SELECT * FROM orders";
    $app = new App;
    $app->validateSessionAdminInside();

    $orders = $app->selectAll($query);

?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h1 class="h4 mb-4 d-inline">Commandes</h1>
            
              <div class="table-responsive"><table class="table align-middle">
                <thead>
                  <tr>
                  <th scope="col">nom</th>
                  <th scope="col">e-mail</th>
                  <th scope="col">ville</th>
                  <th scope="col">pays</th>
                  <th scope="col">numéro_de_téléphone</th>
                  <th scope="col">adresse</th>
                  <th scope="col">prix_total</th>
                  <th scope="col">statut</th>
                  <th scope="col">modifier</th>
                  <th scope="col">supprimer</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($orders as $order) : ?>
                  <tr>
                    <td><?php echo htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($order->email, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($order->town, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($order->country, ENT_QUOTES, 'UTF-8'); ?></td>
                 
                    <td><?php echo htmlspecialchars($order->phone_number, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                    <?php echo nl2br(htmlspecialchars($order->address, ENT_QUOTES, 'UTF-8')); ?>
                    </td>
                    <td>DA <?php echo number_format((float) $order->total_price, 2, ',', ' '); ?></td>
                    <td><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></td>

                    <td><a href="status.php?id=<?php echo (int) $order->id; ?>" class="btn btn-primary">Modifier</a></td>
                    <td>
                      <form method="POST" action="delete-orders.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="id" value="<?php echo (int) $order->id; ?>">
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
