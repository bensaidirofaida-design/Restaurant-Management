<?php require "../../config/config.php"; ?>
<?php require "../../libs/App.php"; ?>
<?php require "../layouts/header.php"; ?>
<?php 


    $query = "SELECT * FROM admins";
    $app = new App;
    $app->validateSessionAdminInside();

    $admins = $app->selectAll($query);

?>

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">administrateurs</h5>
             <a  href="create-admins.php" class="btn btn-primary mb-4 text-center float-right">créer des administrateurs</a>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">nom d'administrateur</th>
                    <th scope="col">e-mail</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($admins as $admin) : ?>
                    <tr>
                      <th scope="row"><?php echo $admin->id; ?></th>
                      <td><?php echo htmlspecialchars($admin->adminname, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo htmlspecialchars($admin->email, ENT_QUOTES, 'UTF-8'); ?></td>
                    
                    </tr>
                  <?php endforeach; ?>
                 
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>


<?php require "../layouts/footer.php"; ?>
