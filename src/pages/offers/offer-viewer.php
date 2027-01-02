<?php

// Page title
$pageTitle = 'صفحة العرض';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';

$fieldsCleaner = new FieldsCleaner();

// Offer id
$offerId = $_GET['id'];

// Get offer informations from database by url
$offer = getQuery('SELECT *, o.id AS offer_id, u.id AS user_id FROM offers o INNER JOIN users u WHERE o.id = ? AND u.id = publisher LIMIT 1;', 'assoc', true, (int) $offerId);

// If there's not offer in database
if (!isset($offer) || !isset($offerId) || empty($offerId)) {
    // Redirect the user to not found page
    header('location: not-found.php');
    // Kill next process
    die();
}

// Get comments from database
$comments = getQuery('SELECT *, c.id AS comment_id, o.id AS offer_id, u.id AS user_id, u.avatar FROM comments c INNER JOIN offers o, users u WHERE offer = ? AND offer = o.id AND commenter = u.id;', 'all', true, (int) $offerId);

// Delete offer
if (isset($_POST['delete_offer'])) {
    // Delete the offer from database
    postQuery('DELETE FROM offers WHERE id = ?;', true, (int) $offerId);

    if ($offer['img'] != null) {
        unlink($offer['img']);
    }

    // Redirect the user to offers page
    header('location: offers.php');
    // Kill next process
    die();
}

// Send comment
if (isset($_POST['send_comment'])) {
    // User fields
    $commentInput = stringSanitizer($_POST['comment']);

    // Set maximum length
    $fieldsCleaner->maximumLength($commentInput, 150);

    // Check if important fields is empty or not
    $fieldsCleaner->isEmpty($commentInput);

    // If there's not errors
    if (!count($errors)) {
        // Send the comment to database
        postQuery('INSERT INTO comments (content, offer, commenter, commented_at) VALUES (?, ?, ?, ?);', true, $commentInput, (int) $offerId, (int) $userInformations['id'], $currentDate);

        // If the commenter not publisher
        if ($userInformations['id'] != $offer['publisher']) {
            // Notification content
            $notificationContent = 'ارسل <a href="' . BASE_URL . 'profile.php?username=' . $userInformations['username'] . '">' . $userInformations['username'] . '</a> تعليق جديد لعرض <a href="' . BASE_URL . 'offer-viewer.php?id=' . $offerId . '">' . $offer['name'] . '</a>';

            // Send notification to offer publisher
            postQuery('INSERT INTO notifications (notification_content, user, notificated_at) VALUES (?, ?, ?);', true, $notificationContent, (int) $offer['publisher'], $currentDate);
        }

        // Push the value in array
        array_push($successes, 'تم ارسال التعليق');
    }
}

// Delete comment
if (isset($_POST['delete_comment'])) {
    // User fields
    $commentId = stringSanitizer($_POST['delete_comment']);
    $commentIdStmt = getQuery('SELECT `id`, `commenter` FROM `comments` where `id` = ?;', 'assoc', true, (int)$commentId);

    if($commentIdStmt['commenter'] != $userInformations['id']){

        array_push($errors, 'حدث خطأ ما');

    }

    // If there's not errors
    if (!count($errors)) {
        // Delete the comment from database
        postQuery('DELETE FROM comments WHERE id = ?;', true, (int) $commentId);

        // Push the value in array
        array_push($successes, 'تم حذف التعليق بنجاح');
    }
}

// Report offer
if (isset($_POST['report_offer'])) {
    // User fields
    $reason = stringSanitizer($_POST['reason']);

    // If there's not errors
    if (!count($errors)) {
        // Send the report to database
        postQuery('INSERT INTO reports (reason, reporter, offer, reported_at) VALUES (?, ?, ?, ?)', true, $reason, (int) $userInformations['id'], (int) $offerId, $currentDate);

        // Push the value in array
        array_push($successes, 'تم الابلاغ بنجاح');
    }
}
?>


<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<?php if (isset($userInformations) && $userInformations['id'] != $offer['publisher']) { ?>
    <div class="modal-mask close" data-target=".modal.show"></div>
    <form method="POST" id="report-modal" class="modal">
        <div class="modal-heading">
            <p class="modal-title">
                الإبلاغ عن عرض مخالف
            </p>
            <button type="button" class="close" data-target="report-modal">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                    <path d="M17.2197 5.71967C17.5126 5.42678 17.9873 5.42678 18.2802 5.71967C18.5731 6.01256 18.5731 6.48732 18.2802 6.78022L13.0605 11.9999L18.2802 17.2197C18.5731 17.5126 18.5731 17.9873 18.2802 18.2802C17.9873 18.5731 17.5126 18.5731 17.2197 18.2802L11.9999 13.0605L6.78022 18.2802C6.48732 18.5731 6.01256 18.5731 5.71967 18.2802C5.42678 17.9873 5.42678 17.5126 5.71967 17.2197L10.9394 11.9999L5.71967 6.78022C5.42678 6.48732 5.42678 6.01256 5.71967 5.71967C6.01256 5.42678 6.48732 5.42678 6.78022 5.71967L11.9999 10.9394L17.2197 5.71967Z" fill="black" />
                </svg>
            </button>
        </div>
        <div class="modal-content">
            <div class="form-field">
                <label for="reason">السبب</label>
                <select name="reason" id="reason" class="form-input" required>
                    <option value="0" selected disabled>الرجاء الاختيار</option>
                    <option value="محتوى مخل">محتوى مخل</option>
                    <option value="محتوى نصب و احتيال">محتوى نصب و احتيال</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="report_offer" class="theme-primary butified sm">إرسال البلاغ</button>
            <button type="button" class="theme-secondary close butified sm" data-target="#report-modal">إغلاق</button>
        </div>
    </form>
<?php } ?>

<!-- Offer card -->
<div class="container py-12">
    <div class="card">
        <p class="card-heading"><?php echo $offer['name']; ?></p>
        <div class="card-content grid gap-8">
            <!-- Heading of offer -->
            <div class="grid gap-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 md:gap-0">
                    <a href="<?= BASE_URL . 'profile.php?username=' . $offer['username']; ?>" class="text-primary-500 hover:text-primary-400 active:text-primary-600 text-lg font-medium"><?php echo $offer['username']; ?></a>
                    <?php if (isset($userInformations)) { ?>
                        <div class="flex flex-col md:flex-row md:items-center gap-2">
                            <?php if ($offer['publisher'] == $userInformations['id']) { ?>
                                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) . '?id=' . $offerId; ?>" onsubmit="return confirm('هل انت متأكد؟')">
                                    <button name="delete_offer" value="<?php echo $offer['offer_id']; ?>" class="theme-error w-full md:w-auto butified sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.86847 5H3.25C2.83579 5 2.5 5.33579 2.5 5.75C2.5 6.16421 2.83579 6.5 3.25 6.5H3.99997C3.99999 6.5174 4.00061 6.53492 4.00184 6.55253L4.90696 19.4426C5.00811 20.8831 6.20617 22 7.6502 22H16.3498C17.7938 22 18.9919 20.8831 19.093 19.4426L19.9982 6.55253C19.9994 6.53492 20 6.5174 20 6.5H20.75C21.1642 6.5 21.5 6.16421 21.5 5.75C21.5 5.33579 21.1642 5 20.75 5H16.1315C15.6816 3.13507 14.003 1.75 12 1.75C9.99701 1.75 8.31844 3.13507 7.86847 5ZM9.43728 5H14.5627C14.1628 3.97583 13.1658 3.25 12 3.25C10.8342 3.25 9.83724 3.97583 9.43728 5Z" fill="black" />
                                        </svg>
                                        حذف العرض
                                    </button>
                                </form>
                                <a href="<?= BASE_URL . 'edit-offer.php?id=' . $_GET['id']; ?>" class="button theme-secondary butified sm">تعديل العرض</a>
                            <?php } else { ?>
                                <button class="theme-primary butified modal-popup-button" data-target="#report-modal">الإبلاغ عن العرض</button>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="background-img h-32 rounded-lg" style="background-image: url(<?= htmlspecialchars(BASE_URL . ($offer['img'] != null ? 'public/' . $offer['img'] : $imgPlaceHolder['blank_img'])) ?>);"></div>
            </div>
            <!-- Heading of offer -->
            <!-- Content of offer -->
            <div class="grid gap-4">
                <p class="text-dimmed leading-relaxed!"><?php echo preg_replace("/\n/i", '<br>', $offer['description']); ?></p>
                <div class="flex items-center gap-2">
                    <span><?php echo $offer['category'] ?></span>
                    <div class="seperator-dot"></div>
                    <span dir="ltr"><?php echo $offer['price'] . ' SAR' ?></span>
                    <div class="seperator-dot"></div>
                    <span><?php echo $offer['shared_at'] ?></span>
                </div>
            </div>
            <!-- Content of offer -->
        </div>
    </div>
</div>
<!-- Offer card -->

<!-- Comments -->
<div class="container pb-12">
    <?php if (isset($userInformations)) { ?>
        <div class="card">
            <form method="POST" class="card-content grid gap-4">
                <div class="form-field">
                    <label for="comment">التعليق</label>
                    <textarea name="comment" id="comment" class="form-input length-counter-input" maxlength="150" required data-label="#comment-label"></textarea>
                    <p id="comment-label"></p>
                </div>
                <button name="send_comment" class="theme-primary butified me-auto">إرسال التعليق</button>
            </form>
        </div>
    <?php } ?>

    <!-- Comments -->
    <div class="grid gap-4 pt-12">
        <h1 class="page-container-title">التعليقات</h1>
        <?php if (count($comments)) { ?>
            <div class="grid gap-6">
                <?php foreach ($comments as $comment) { ?>
                    <?php include __DIR__ . '/../../components/inline-comment-card.php' ?>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="empty-state">لا توجد تعليقات بعد</p>
        <?php } ?>
    </div>
    <!-- Comments -->
</div>
<!-- Comments -->


<!-- Current page scripts -->
<script src="<?= BASE_URL . 'src/js/modal.js' ?>"></script>
<?php if (isset($userInformations)) { ?>
    <script src="<?= BASE_URL . 'src/js/length-counter.js' ?>"></script>
<?php } ?>
<!-- Current page scripts -->
<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>