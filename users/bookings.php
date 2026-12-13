<?php require "../config/config.php"; ?>
<?php require "../libs/App.php"; ?>
<?php
    $app = new App;
    $app->startingSession();
    $app->requireUser();
?>
<?php require "../includes/header.php"; ?>
<?php 

    $query = "SELECT * FROM bookings WHERE user_id = :user_id ORDER BY created_at DESC";
    $bookings = $app->selectAll($query, [':user_id' => $_SESSION['user_id']]);


?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Réservations</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="../index.php">Acceuil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Réservations</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->


        <!-- Service Start -->
            <div class="container">
                
                <div class="col-md-12">
                    <table class="table">
                        <thead>
                        <tr>
<th scope="col">nom</th>
<th scope="col">e-mail</th>
<th scope="col">date_réservation</th>
<th scope="col">nombre_personnes</th>
<th scope="col">demande_spéciale</th>
<th scope="col">statut</th>

<th scope="col">avis</th>
</tr>
                        </thead>
                        <tbody>
                            <?php if(sizeof($bookings) > 0) : ?>
                                <?php foreach($bookings as $booking) : ?>
                                    <tr>
                                        <th><?php echo htmlspecialchars($booking->name, ENT_QUOTES, 'UTF-8'); ?></th>
                                        <td><?php echo htmlspecialchars($booking->email, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($booking->date_booking, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo (int) $booking->num_people; ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($booking->special_request, ENT_QUOTES, 'UTF-8')); ?></td>
                                        <td><?php echo htmlspecialchars($booking->status, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <?php if($booking->status == "Confirmed") : ?>
                                            <td><a href="<?php echo APPURL; ?>/users/review.php" class="btn btn-success text-white">donnez-nous votre avis</a></td>
                                        <?php else : ?>
                                            <td>—</td>
                                        <?php endif; ?>    
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                
                                <tr><td colspan="7"><div class="alert alert-info mb-0">Aucune réservation pour le moment.</div></td></tr>
                            <?php endif; ?>    
                               
                       
                        </tbody>
                      </table>
                      
                </div>
            </div>
        <!-- Service End -->
        

<?php require "../includes/footer.php"; ?>
