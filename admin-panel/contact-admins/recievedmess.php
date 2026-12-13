<?php require "../../config/config.php"; ?>
<?php require "../../libs/App.php"; ?>
<?php require "../layouts/header.php"; ?>

<?php 
    $query = "SELECT * FROM contact";
    $app = new App;
    $app->validateSessionAdminInside();

    $contacts = $app->selectAll($query);

    // Function to limit the message to 20 words
    function truncateMessage($message, $wordLimit = 20) {
        $words = explode(' ', $message);
        if (count($words) > $wordLimit) {
            return implode(' ', array_slice($words, 0, $wordLimit)) . '...';
        }
        return $message;
    }
?>

<div class="row">
  <div class="col">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4 d-inline">Contact Messages</h5>

        <div class="table-responsive"><table class="table align-middle">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nom</th>
              <th scope="col">Email</th>
              <th scope="col">Sujet</th>
              <th scope="col">Message</th>
              <th scope="col">Supprimer</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($contacts as $contact) : ?>
              <tr>
                <th scope="row"><?php echo $contact->id; ?></th>
                <td>                <?php echo htmlspecialchars($contact->name, ENT_QUOTES, 'UTF-8'); ?></td>
                <td>                <?php echo htmlspecialchars($contact->email, ENT_QUOTES, 'UTF-8'); ?></td>
                <td>                <?php echo htmlspecialchars($contact->subject, ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                  <!-- Truncate the message to 20 words and add a "Read More" link -->
                  <span class="message-preview" id="message-<?php echo $contact->id; ?>">
                    <?php echo htmlspecialchars(truncateMessage($contact->message), ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                  <?php if (str_word_count($contact->message) > 20) : ?>
                    <a href="javascript:void(0);" class="read-more" onclick="toggleMessage(<?php echo $contact->id; ?>)">Read More</a>
                    <div class="full-message" id="full-message-<?php echo $contact->id; ?>" style="display:none;">
                      <?php echo nl2br(htmlspecialchars($contact->message, ENT_QUOTES, 'UTF-8')); ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST" action="delete-contact.php">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($app->csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="id" value="<?php echo (int) $contact->id; ?>">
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

<!-- JavaScript to toggle message visibility -->
<script>
  function toggleMessage(id) {
    var fullMessage = document.getElementById('full-message-' + id);
    var messagePreview = document.getElementById('message-' + id);
    
    if (fullMessage.style.display === 'none') {
      fullMessage.style.display = 'block';
      messagePreview.style.display = 'none';
    } else {
      fullMessage.style.display = 'none';
      messagePreview.style.display = 'inline';
    }
  }
</script>

<?php require "../layouts/footer.php"; ?>
