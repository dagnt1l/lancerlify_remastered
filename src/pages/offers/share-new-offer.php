<?php

// Page title
$pageTitle = 'نشر عرض جديد';

// Require header
require_once __DIR__ . '/../../templates/header.php';

// If the user is not signed in
if (!isset($userInformations)) {
    // Redirect the user to not found page
    header('location: not-found.php');
    // Kill next process
    die();
}

require_once __DIR__ . '/../../Classes/FileCleaner.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';

// File cleaner
$fileCleaner = new FileCleaner();
// Fields cleaner
$fieldsCleaner = new FieldsCleaner();

// Share new offer
if (isset($_POST['share_new_offer'])) {
    // User fields
    $offerName = stringSanitizer($_POST['offer_name']);
    $offerDescription = stringSanitizer($_POST['offer_description']);
    $offerPrice = $_POST['offer_price'];
    $offerImg = $_FILES['offer_img'];

    // Check if important fields is empty or not
    $fieldsCleaner->isEmpty($offerName, $offerDescription, $offerPrice);

    // Set minimum length
    $fieldsCleaner->minimumLength($offerName, 4);
    $fieldsCleaner->minimumLength($offerDescription, 4);

    // Set maximum length
    $fieldsCleaner->maximumLength($offerName, 30);
    $fieldsCleaner->maximumLength($offerDescription, 300);

    // Check if important fields is empty or not
    if (empty($_POST['offer_category'])) {
        // Push the value in array
        array_push($errors, 'الرجاء اختيار تصنيف');
    } else {
        // Set offer category in variable
        $offerCategory = stringSanitizer($_POST['offer_category']);
    }

    // If there's errors
    if (isset($errors)) {
        // Set the informations in user fields session
        $userFields['offer_name'] = $offerName;
        $userFields['offer_description'] = $offerDescription;
        $userFields['offer_price'] = $offerPrice;
    }

    // If offer price isn't integer
    if (!filter_var($offerPrice, FILTER_VALIDATE_INT)) {
        // Push the value in array
        array_push($errors, 'الرجاء كتابة السعر بشكل عدد صحيح');
    }

    // If there's not image
    if (empty($offerImg['tmp_name'])) {
        $offerImgDir = null;
    } else {
        $fileCleaner->checkDir(BASE_URL . 'public/uploads/offers');
        $fileCleaner->checkFileType($offerImg);
        $fileCleaner->checkFileSize($offerImg);
        $fileCleaner->uploadFile($offerImg, 'offers', time() . $offerImg['name']);
        $offerImgDir = $fileCleaner->returnFileDir($offerImg);
    }

    // If there's not errors
    if (!count($errors)) {
        // Clear the inpts from user fields session
        unset($userFields);

        postQuery('INSERT INTO offers (name, description, price, category, img, publisher, shared_at) VALUES (?, ?, ?, ?, ?, ?, ?);', true, $offerName, $offerDescription, (int) $offerPrice, $offerCategory, (string) $offerImgDir, (int) $userInformations['id'], $currentDate);

        // Push the value in array
        array_push($successes, 'تم نشر العرض');
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- Share new offer form -->
<section class="container py-12">
    <div class="card">
        <p class="card-heading">انشر عرضًا جديدًا</p>
        <div class="card-content dark:[&_.form-input]:bg-midnight-800 dark:[&_.form-input]:focus:bg-transparent">
            <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST" class="mt-4 grid gap-6" enctype="multipart/form-data">
                <div class="form-field">
                    <label for="offer-name">اسم العرض</label>
                    <input type="text" name="offer_name" id="offer-name" class="form-input" placeholder="مثال: تصميم عرض احترافي" value="<?php echo isset($userFields['offer_name']) ? $userFields['offer_name'] : ''; ?>" required />
                </div>
                <div class="form-field">
                    <label for="offer-description">وصف العرض</label>
                    <textarea data-label="#offer-description-label" name="offer_description" id="offer-description" class="form-input length-counter-input" placeholder="صف بدقة ماذا ستقدم" required maxlength="300"><?php echo isset($userFields['offer_description']) ? $userFields['offer_description'] : ''; ?></textarea>
                    <p id="offer-description-label"></p>
                </div>
                <div class="form-field">
                    <label for="offer-price">السعر</label>
                    <input type="text" name="offer_price" id="offer-price" class="form-input" placeholder="ادخل رقم صحيح بدون فواصل" value="<?php echo isset($userFields['offer_price']) ? $userFields['offer_price'] : ''; ?>" required />
                </div>
                <div class="form-field">
                    <label for="offer-category">التصنيف</label>
                    <select name="offer_category" id="offer-category" class="form-input" required>
                        <?php foreach ($offerCategories as $category) { ?>
                            <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="offer-img">صورة العرض</label>
                    <input type="file" name="offer_img" id="offer-img" accept=".png, .jpg, .gif, .svg, .bmp" hidden />
                    <label for="offer-img" class="upload-space">
                        <span class="icon:size-4.5 text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                <path d="M11.25 18.75V12.75H5.25C4.83579 12.75 4.5 12.4142 4.5 12C4.5 11.5858 4.83579 11.25 5.25 11.25H11.25V5.25C11.25 4.83579 11.5858 4.5 12 4.5C12.4142 4.5 12.75 4.83579 12.75 5.25V11.25H18.75C19.1642 11.25 19.5 11.5858 19.5 12C19.5 12.4142 19.1642 12.75 18.75 12.75H12.75V18.75C12.75 19.1642 12.4142 19.5 12 19.5C11.5858 19.5 11.25 19.1642 11.25 18.75Z" fill="black" />
                            </svg>
                            اضغط هنا لإضافة صورة
                        </span>
                    </label>
                </div>
                <button name="share_new_offer" class="theme-primary butified me-auto mt-4">نشر العرض</button>
            </form>
        </div>
    </div>
</section>
<!-- Share new offer form -->


<!-- Current page scripts -->
<script src="<?= BASE_URL ?>src/js/length-counter.js"></script>
<!-- Current page scripts -->
<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>
