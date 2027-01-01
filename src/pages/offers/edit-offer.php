<?php

// Page title
$pageTitle = 'تعديل العرض';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';
require_once __DIR__ . '/../../Classes/FileCleaner.php';

// Fields cleaner
$fieldsCleaner = new FieldsCleaner();
$fileCleaner = new FileCleaner();

// Offer id
$offerId = $_GET['id'];

// Get offer informations from database by url
$offer = getQuery('SELECT * FROM offers WHERE id = ? LIMIT 1;', 'assoc', true, (int) $offerId);

// If the user not the publisher
if ($userInformations['id'] != $offer['publisher']) {
    // Redirect the user to not found page
    header('location: not-found.php');
    // Kill next process
    die();
}

// Edit offer
if (isset($_POST['edit_offer'])) {
    // User fields
    $offerName = stringSanitizer($_POST['offer_name']);
    $offerDescription = stringSanitizer($_POST['offer_description']);
    $offerPrice = stringSanitizer($_POST['offer_price']);
    $offerCategory = stringSanitizer($_POST['offer_category']);
    $offerImg = $_FILES['offer_img'];

    // Check important fields is empty or not
    $fieldsCleaner->isEmpty([$offerName, $offerDescription, $offerPrice]);

    // Set minimum length
    $fieldsCleaner->minimumLength($offerName, 4);
    $fieldsCleaner->minimumLength($offerDescription, 4);

    // Set maximum length
    $fieldsCleaner->maximumLength($offerName, 30);
    $fieldsCleaner->maximumLength($offerDescription, 150);

    // If there's not image
    if (empty($offerImg['tmp_name'])) {
        // Set null value to offer image
        $offerImgDir = $offer['img'];
    } else {
        $fileCleaner->checkDir('public/uploads/offers');
        $fileCleaner->checkFileType($offerImg);
        $fileCleaner->checkFileSize($offerImg);
        $fileCleaner->uploadFile($offerImg, 'offers', time() . $offerImg['name']);
        $offerImgDir = $fileCleaner->returnFileDir();
    }

    // If there's not errors
    if (!count($errors)) {
        // Update offer informations in database
        postQuery('UPDATE offers SET name = ?, description = ?, price = ?, category = ?, img = ? WHERE id = ?;', true, $offerName, $offerDescription, (int) $offerPrice, $offerCategory, $offerImgDir, (int) $offerId);

        // Push the value to array
        array_push($successes, 'تم تحديث العرض بنجاح');
    }
}
?>


<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- Edit offer -->
<section class="container py-12">
    <div class="card">
        <p class="card-heading">تعديل العرض</p>
        <form method="POST" class="card-content grid gap-4" enctype="multipart/form-data">
            <div class="form-field">
                <label for="offer-name">اسم العرض</label>
                <input type="text" name="offer_name" id="offer-name" class="form-input" required value="<?= $offer['name'] ?>" maxlength="" />
            </div>
            <div class="form-field">
                <label for="offer-description">وصف العرض</label>
                <textarea name="offer_description" id="offer-description" class="form-input lenght-counter-input" data-label="#offer-description-label" maxlength="300" required><?= $offer['description']; ?></textarea>
                <p id="offer-description-label"></p>
            </div>
            <div class="form-field">
                <label for="offer-price">سعر العرض</label>
                <input type="text" name="offer_price" id="offer-price" class="form-input" required value="<?= $offer['price'] ?>" maxlength="" />
            </div>
            <div class="form-field">
                <select name="offer_category" id="offer-category" class="form-input">
                    <option value="<?= $offer['category']; ?>" selected><?= $offer['category']; ?> (التصنيف الافتراضي)</option>
                    <?php foreach ($offerCategories as $category) { ?>
                        <?php if ($offer['category'] != $category) { ?>
                            <option value="<?= $category; ?>"><?= $category; ?></option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="offer-img" class="upload-space">
                    صورة العرض - اضغط لإختيار صورة
                </label>
                <input type="file" name="offer_img" id="offer-img" accept=".png, .jpg, .gif, .bmp, .svg" hidden />
                <p class="text-dimmed mt-6 text-xs">PNG أو JPG أو GIF أو BMP أو SVG، بحجم أقصاه 5 ميجابايت</p>
            </div>
            <button name="edit_offer" class="theme-primary butified me-auto">حفظ التعديلات</button>
        </form>
    </div>
</section>
<!-- Edit offer -->

<!-- Current page scripts -->
<!-- Current page scripts -->
<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>