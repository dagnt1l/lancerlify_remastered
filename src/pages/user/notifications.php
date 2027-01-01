<?php

// Page title
$pageTitle = 'التنبيهات';

// Require other files
require_once __DIR__ . '/../../templates/header.php';

// If the user not logged in
if (!isset($userInformations)) {
    // Redirect the user to not found page
    header('location:' . BASE_URL . 'not-found.php');
    // Kill next process
    die();
}

// Get notifications from database
$notifications = getQuery('SELECT * FROM notifications WHERE user = ?;', 'all', true, (int) $userInformations['id']);

// Delete notification
if (isset($_POST['delete_notification'])) {
    // Notification id
    $notificationId = stringSanitizer($_POST['delete_notification']);

    // If there's not errors
    if (!count($errors)) {
        // Delete notification from database
        postQuery('DELETE FROM notifications WHERE id = ?;', true, (int) $notificationId);

        // Push the value in array
        array_push($successes, 'تم حذف التنبيه');
    }
}
?>

    <?php require_once __DIR__ . '/../../components/alerts.php'; ?>

    <!-- Notifications -->
    <section class="container py-12">
      <div class="card">
        <p class="card-heading">التنبيهات</p>
        <div class="card-content">
          <!-- Notifications -->
          <?php if(count($notifications)){ ?>
            <?php foreach($notifications as $notification){ ?>
                <?php include __DIR__ . '/../../components/notification-card.php' ?>
            <?php } ?>
          <?php } else { ?>
          <div class="empty-state">لا توجد تنبيهات بعد</div>
          <?php } ?>
          <!-- Notifications -->
        </div>
      </div>
    </section>
    <!-- Notifications -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>
