<?php

http_response_code(404);

// Page title
$pageTitle = 'غير موجود';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
?>


<section class="h-screen grid place-content-center container">
    <img src="<?= BASE_URL . '/public/images/not_found.svg' ?>" alt="not_found" class="w-full max-w-3xs" />
    <div class="grid gap-4 mt-12 text-center">
        <h1 class="font-medium text-3xl">الصفحة غير موجودة</h1>
        <p class="text-dimmed text-sm">ربما تغيّر الرابط أو حُذفت الصفحة.</p>
    </div>
    <a href="<?= BASE_URL . 'index.php' ?>" class="button theme-primary butified mt-6">العودة للرئيسية</a>
</section>


<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>