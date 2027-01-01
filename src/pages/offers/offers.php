<?php

// Page title
$pageTitle = 'العروض';

// Require other files
require_once __DIR__ . '/../../templates/header.php';

// Get offers from database
$result = getQuery("SELECT *, o.id AS offer_id, u.id AS user_id FROM offers o INNER JOIN users u WHERE role != 'banned' AND publisher = u.id ORDER BY o.id DESC;", 'all');

// Search offer name
if (isset($_POST['search_offer_name'])) {
    // User fields
    $offerName = stringSanitizer($_POST['offer_name']);

    // If there's not errors
    if (!count($errors)) {
        // Get offers from database by offer name
        $result = getQuery("SELECT *, o.id AS offer_id, u.id AS user_id FROM offers o INNER JOIN users u WHERE name LIKE CONCAT('%', ?, '%') AND role != 'banned' AND publisher = u.id ORDER BY o.id DESC;", 'all', true, $offerName);
    }
}

// Search by offer category
if (isset($_POST['search_offer_category'])) {
    // Check if important fields is empty or not
    if (empty($_POST['offer_category'])) {
        // Push the value in array
        array_push($errors, 'الرجاء اختيار تصنيف');
    } else {
        // Set offer category in variable
        $offerCategory = $_POST['offer_category'];
    }

    // If there's not errors
    if (!count($errors)) {
        // Get offers from database by offer category
        $result = getQuery("SELECT *, o.id AS offer_id, u.id AS user_id FROM offers o INNER JOIN users u WHERE category = ? AND role != 'banned' AND publisher = u.id ORDER BY o.id DESC;", 'all', true, $offerCategory);
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- Offers -->
<section class="container grid grid-cols-1 gap-8 py-14 md:grid-cols-4">
    <!-- Col 1 -->
    <div class="card">
        <p class="card-heading">تصفية العروض</p>
        <div class="card-content dark:[&_.form-input]:bg-midnight-800 grid gap-8 dark:[&_.form-input]:focus:bg-transparent">
            <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="POST" class="form-field">
                <label for="offer-name">ابحث بإسم العرض</label>
                <input type="text" name="offer_name" id="offer-name" class="form-input" placeholder="مثال: تصميم شعار" required />
                <button name="search_offer_name" class="theme-primary butified me-auto">البحث</button>
            </form>
            <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="POST" class="form-field">
                <label for="offer-category">ابحث بإسم العرض</label>
                <select name="offer_category" id="offer-category" class="form-input" required>
                    <?php foreach ($offerCategories as $category) { ?>
                        <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                    <?php } ?>
                </select>
                <button name="search_offer_category" class="theme-primary butified me-auto">البحث</button>
            </form>
            <div class="grid gap-3">
                <?php if (isset($userInformations)) { ?>
                    <a href="<?= BASE_URL ?>share-new-offer" class="button theme-primary butified w-full">نشر عرض جديد</a>
                <?php } ?>
                <?php if (isset($_POST['search_offer_category']) || isset($_POST['search_offer_name'])) { ?>
                    <!-- Remove search -->
                    <a href="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" class="button theme-secondary butified">ازالة البحث</a>
                    <!-- Remove search -->
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Col 1 -->

    <!-- Col 2 -->
    <div class="card md:col-span-3">
        <p class="card-heading">العروض</p>
        <div class="card-content grid gap-4 [&_.card]:bg-transparent [&_.card]:shadow-none">
            <?php if (!count($result)) { ?>
                <p class="empty-state">لا توجد عروض بعد.</p>
            <?php } else { ?>
                <?php foreach ($result as $offer) { ?>
                    <?php include __DIR__ . '/../../components/inline-offer-card.php' ?>
                <?php } ?>
            <?php }  ?>
        </div>
    </div>
    <!-- Col 2 -->
</section>
<!-- Offers -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>