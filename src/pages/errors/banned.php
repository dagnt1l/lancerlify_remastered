<?php

// Page title
$pageTitle = 'انت محظور';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
?>

<section class="h-screen grid place-content-center container">
    <img src="<?= BASE_URL . '/public/images/logo_red.svg' ?>" alt="logo_red" class="w-full max-w-16 mx-auto" />
    <div class="grid gap-4 mt-12 text-center">
        <h1 class="font-medium text-3xl">تم حظر حسابك</h1>
        <p class="text-dimmed text-sm">حُظر الحساب لمخالفته الشروط والأحكام. إذا تعتقد أن هذا خطأ، راسلنا على [بريد الدعم].</p>
    </div>
</section>

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>
