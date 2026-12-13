<?php require "../../config/config.php"; ?>
<?php require "../../libs/App.php"; ?>
<?php require "../layouts/header.php"; ?>
<?php 


    $query = "SELECT * FROM bookings";
    $app = new App;
    $app->validateSessionAdminInside();

    $bookings = $app->selectAll($query);

?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">Réservations</h5>
            
              <div class="table-responsive"><table class="table align-middle">
                <thead>
                  <tr>
                  <th scope="col">Nom</th>
                  <th scope="col">E-mail</th>
                  <th scope="col">Date de réservation</th>
                  <th scope="col">Personnes</th>
                  <th scope="col">Demande spéciale</th>
                  <th scope="col">Créée le</th>
                  <th scope="col">Statut</th>
                  <th scope="col">Modifier</th>
                  <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($bookings as $booking) : ?>
                    <tr>
                      <td><?php echo htmlspecialchars($booking->name, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo htmlspecialchars($booking->email, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo htmlspecialchars($booking->date_booking, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo (int) $booking->num_people; ?></td>
                      <td>
                      <?php echo nl2br(htmlspecialchars($booking->special_request, ENT_QUOTES, 'UTF-8')); ?>
                      </td>
                      <td><?php echo htmlspecialchars($booking->created_at, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo htmlspecialchars($booking->status, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><a href="status.php?id=<?php echo (int) $booking->id; ?>" class="btn btn-primary">Modifier</a></td>

                      <td>
                        <form method="POST" action="delete-bookings.php">
                          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                          <input type="hidden" name="id" value="<?php echo (int) $booking->id; ?>">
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
