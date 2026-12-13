<?php require "../config/config.php"; ?>
<?php require "../libs/App.php"; ?>
<?php
    $app = new App;
    $app->startingSession();
    $app->requireUser();
?>
<?php require "../includes/header.php"; ?>
<?php 

    $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
    $orders = $app->selectAll($query, [':user_id' => $_SESSION['user_id']]);

    // print_r(count($orders));

    // print_r($orders->rowCount());

?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">commandes</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="../index.php">Acceuil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Commandes</li>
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
                        <th scope="col">ville</th>
                        <th scope="col">pays</th>
                        <th scope="col">code postal</th>
                        <th scope="col">numéro de téléphone</th>
                        <th scope="col">adresse</th>
                        <th scope="col">prix total</th>
                        <th scope="col">statut</th>
                        <th scope="col">date</th>
                        </tr>
                        </thead>
                        <tbody>
                                <?php if (count($orders) > 0) : ?>
                                <?php foreach($orders as $order) : ?>
                                    <tr>
                                        <th><?php echo htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8'); ?></th>
                                        <td><?php echo htmlspecialchars($order->email, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($order->town, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($order->country, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($order->zipcode, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($order->phone_number, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($order->address, ENT_QUOTES, 'UTF-8')); ?></td>
                                        <td>DA <?php echo number_format((float) $order->total_price, 2, ',', ' '); ?></td>
                                        <td><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($order->created_at, ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php else : ?>
                                    <tr><td colspan="10">Aucune commande pour le moment.</td></tr>
                                <?php endif; ?>
                       
                        </tbody>
                      </table>
                      
                </div>
            </div>
        <!-- Service End -->
        

<?php require "../includes/footer.php"; ?>
