<?php

// Page title
$pageTitle = 'الشروط و الاحكام';

// Require other files
require_once __DIR__ . '/../templates/header.php';
?>


<section class="container py-12">
    <div class="card">
        <p class="card-heading">الشروط و الاحكام</p>
        <div class="card-content grid gap-10 py-7">
            <div class="grid gap-3">
                <p class="text-2xl font-medium">ما هو لانسرلايفي</p>
                <p class="text-dimmed text-sm">عبارة عن موقع انشأته في عام 2021 كمشروع نهائي لإتمام لغة PHP</p>
            </div>
            <div class="grid gap-3">
                <p class="text-2xl font-medium">ما شروط نشر العروض؟</p>
                <p class="text-dimmed mb-2 text-lg">يجب ان يكون العرض:</p>
                <ul class="grid list-disc gap-2 ps-4">
                    <li>خاليًا من اي نصب او احتيال</li>
                    <li>خاليًا من المحتوى المخل للآداب</li>
                    <li>مطابقًا للتصنيف المختار</li>
                </ul>
                <p class="text-dimmed mt-4 text-sm">قد تؤدي مخالفة الشروط إلى حظر الحساب.</p>
            </div>
            <a href="https://x.com/dagnt2l" target="_blank" class="icon:size-4 hover:text-dimmed icon:me-1 me-auto text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                    <path d="M17.5652 3.25H20.5319L14.0505 10.6628L21.6753 20.75H15.7052L11.0291 14.6322L5.67867 20.75H2.71017L9.64264 12.8212L2.32812 3.25H8.44986L12.6766 8.84192L17.5652 3.25ZM16.524 18.9731H18.1679L7.55662 4.93359H5.79256L16.524 18.9731Z" fill="black" />
                </svg>
                حسابي على اكس
            </a>
        </div>
    </div>
</section>


<?php // Require other files

require_once __DIR__ . '/../templates/footer.php';

?>
