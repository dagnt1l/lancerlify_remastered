<?php

// Page title
$pageTitle = 'الصفحة الشخصية';

// Require other files
require_once __DIR__ . '/../../templates/header.php';

// Username
$username = $_GET['username'];

// Get user informations from database by url
$user = getQuery('SELECT id, full_name, username, bio, avatar, back_img, role FROM users WHERE username = ? LIMIT 1;', 'assoc', true, $username);

// If the user is banned
if ($user['role'] == 'banned' || (!isset($user) || empty($user))) {
    // Redirect the user to not found page
    header('location: not-found.php');
    // Kill next process
    die();
}

// Get user's offers from database
$offers = getQuery('SELECT *, o.id AS offer_id, u.id AS user_id FROM offers o INNER JOIN users u WHERE publisher = ? AND u.id = publisher;', 'all', true, (int) $user['id']);
?>

<!-- Header -->
<div class="h-36 bg-cover bg-center bg-no-repeat" style="background-image: url(<?= htmlspecialchars(BASE_URL . ($user['back_img'] != null ? 'public/' . $user['back_img'] : $imgPlaceHolder['user_back_img'])) ?>);"></div>
<!-- Header -->
<!-- Content -->
<section class="container md:flex justify-center md:items-center grid md:justify-between py-6 gap-8">
    <div class="grid md:flex justify-center md:justify-start md:items-start gap-4">
        <img src="<?= htmlspecialchars(BASE_URL . ($user['avatar'] != null ? 'public/' . $user['avatar'] : $imgPlaceHolder['user_avatar'])) ?>" alt="" class="avatar w-16 mx-auto md:mx-0" />
        <div class="text-center md:text-start">
            <h1 class="text-2xl font-medium"><?= $user['full_name'] != null ? $user['full_name'] : $user['username'] ?></h1>
            <?php if ($user['full_name'] != null) { ?>
                <p class="text-dimmed mt-2"><?= $user['username'] ?></p>
            <?php } ?>

            <?php if ($user['bio'] != null) { ?>
                <p class="text-dimmed mt-4"><?= $user['bio'] ?></p>
            <?php } ?>
        </div>
    </div>
    <?php if (isset($userInformations) && $user['id'] == $userInformations['id']) { ?>
        <a href="<?= BASE_URL ?>settings.php" class="button theme-primary butified mx-auto md:mx-0">
            تعديل ملفي
        </a>
    <?php } ?>
</section>
<!-- Content -->

<!-- Offers -->
<section class="container mt-12">
    <h1 class="section-title">عروض <?php echo $user['username'] ?></h1>
    <?php if (count($offers)) { ?>
        <!-- Components -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($offers as $offer) { ?>
                <?php include __DIR__ . '/../../components/offer-card.php'; ?>
            <?php } ?>
        </div>
        <!-- Components -->
    <?php } else { ?>
        <h4 class="empty-state col-span-full">لا توجد عروض الى الآن</h4>
    <?php } ?>
</section>
<!-- Offers -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>