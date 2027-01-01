<?php

// Page title
$pageTitle = 'الصفحة الرئيسية';

// Require other files
require_once __DIR__ . '/src/templates/header.php';

// Get offers from database
$offers = getQuery('SELECT *, o.id AS offer_id, u.id AS user_id FROM offers o INNER JOIN users u WHERE publisher = u.id ORDER BY o.id DESC LIMIT 4;', 'all');

// Get comments from database
$comments = getQuery('SELECT *, c.id AS comment_id, o.id AS offer_id, u.id AS user_id, u.avatar FROM comments c INNER JOIN offers o, users u WHERE commenter = u.id AND offer = o.id ORDER BY c.id DESC LIMIT 4;', 'all');
?>

<!-- Hero section -->
<section class="hero">
  <div class="max-w-xl">
    <h1 class="title">اعرض خدمتك، واحتفظ بأرباحك كاملة</h1>
    <p class="text"><span><?php echo $config['app_name']; ?></span> منصة للعمل الحر: انشر عروضك مجانًا وبدون أي عمولة.</p>
    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-5 sm:*:scale-110">
      <?php if (!isset($userInformations)) { ?>
        <a href="<?= BASE_URL ?>src/pages/auth/login.php" class="button theme-primary butified me-auto md:me-0">انضم الآن</a>
      <?php } ?>
      <a href="<?= BASE_URL ?>src/pages/offers/offers.php" class="button theme-secondary butified me-auto md:me-0">
        تصفح العروض
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 5.29289C11.0976 5.68342 11.0976 6.31658 10.7071 6.70711L6.41422 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L10.7071 17.2929C11.0976 17.6834 11.0976 18.3166 10.7071 18.7071C10.3166 19.0976 9.68342 19.0976 9.29289 18.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L9.29289 5.29289C9.68342 4.90237 10.3166 4.90237 10.7071 5.29289Z" />
        </svg>
      </a>
    </div>
  </div>
  <img src="./public/images/lost_online.svg" class="w-full max-w-60 md:max-w-80 lg:max-w-96" alt="lost_online" />
</section>
<!-- Hero section -->

<section class="container py-12">
  <h1 class="section-title">لماذا لانسرلايفي؟</h1>
  <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-7">
    <!-- Cols -->
    <div class="card">
      <div class="card-content flex items-center gap-4">
        <div class="icon-container">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
            <path d="M18.25 3.00391C19.7688 3.00391 21 4.23512 21 5.75391V18.2539C21 19.7727 19.7688 21.0039 18.25 21.0039H15.75C14.2312 21.0039 13 19.7727 13 18.2539V5.75391C13 4.23512 14.2312 3.00391 15.75 3.00391H18.25Z" fill="black" />
            <path d="M8.25 13C9.76878 13 11 14.2312 11 15.75V18.25C11 19.7688 9.76878 21 8.25 21H5.75C4.23122 21 3 19.7688 3 18.25V15.75C3 14.2312 4.23122 13 5.75 13H8.25Z" fill="black" />
            <path d="M8.25 3C9.76878 3 11 4.23122 11 5.75V8.25C11 9.76878 9.76878 11 8.25 11H5.75C4.23122 11 3 9.76878 3 8.25V5.75C3 4.23122 4.23122 3 5.75 3H8.25Z" fill="black" />
          </svg>
        </div>
        <div>
          <h5 class="card-title">سهل الاستخدام</h5>
          <p class="card-text">انشر عرضك الأول خلال دقائق.</p>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-content flex items-center gap-4">
        <div class="icon-container">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
            <path d="M18 7.5C18 9.433 16.433 11 14.5 11C12.567 11 11 9.433 11 7.5C11 5.567 12.567 4 14.5 4C16.433 4 18 5.567 18 7.5Z" fill="black" />
            <path d="M12.0731 3.12743C10.5384 3.98106 9.5 5.61927 9.5 7.5C9.5 8.01995 9.57937 8.52136 9.72664 8.99278C9.65171 8.99757 9.57614 9 9.5 9C7.567 9 6 7.433 6 5.5C6 3.567 7.567 2 9.5 2C10.5175 2 11.4336 2.4342 12.0731 3.12743Z" fill="black" />
            <path d="M14.2994 12.4307C14.6065 12.4487 14.8247 12.7368 14.7584 13.0371L14.5816 13.835C14.3105 15.0553 13.1789 15.8878 11.9332 15.7842L9.0406 15.5434C8.76552 15.5205 8.52395 15.7249 8.50102 16C8.4781 16.2751 8.68248 16.5167 8.95754 16.5396L11.8501 16.7812C13.339 16.9052 14.7085 16.0728 15.3139 14.7638C15.405 14.5669 15.5575 14.401 15.7589 14.3204L18.4888 13.2275C19.9123 12.6584 21.5226 13.3943 22.025 14.8428L22.0944 15.0421C22.2154 15.3894 22.0667 15.7732 21.7434 15.9483L13.2212 20.5645C12.412 21.0027 11.4751 21.1487 10.5709 20.9775L5.59234 20.0342C5.46975 20.011 5.34502 20 5.22026 20H4.52896C4.21263 20 3.93031 19.8015 3.82324 19.5039L2.06012 14.6027C1.91807 14.2078 2.12763 13.7732 2.52505 13.6385L6.68413 12.2285C6.96071 12.1309 7.2473 12.0673 7.53765 12.0322L14.2994 12.4307Z" fill="black" />
          </svg>
        </div>
        <div>
          <h5 class="card-title">بدون عمولة</h5>
          <p class="card-text">النشر مجاني، وأرباحك كلها لك.</p>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-content flex items-center gap-4">
        <div class="icon-container">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
            <path d="M5.75 2C4.7835 2 4 2.7835 4 3.75V21.25C4 21.6642 4.33579 22 4.75 22C5.16421 22 5.5 21.6642 5.5 21.25V15.5H19.3815C20.7792 15.5 21.6129 13.9422 20.8376 12.7793L18.2438 8.88868C18.1879 8.8047 18.1879 8.6953 18.2438 8.61133L20.8376 4.72073C21.6129 3.55775 20.7792 2 19.3815 2H5.75Z" fill="black" />
          </svg>
        </div>
        <div>
          <h5 class="card-title">إبلاغ سريع</h5>
          <p class="card-text">أبلغ عن أي عرض مخالف بخطوتين.</p>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-content flex items-center gap-4">
        <div class="icon-container">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.1304 2.24952C11.6949 2.06136 12.3051 2.06136 12.8696 2.24952L19.1196 4.33285C20.2426 4.70717 21 5.75805 21 6.94173V11.9126C21 14.6499 19.8165 16.6703 18.1412 18.2599C16.4942 19.8227 14.3404 20.9977 12.3561 22.0682C12.1338 22.1881 11.8662 22.1881 11.6439 22.0682C9.65956 20.9977 7.5058 19.8227 5.85876 18.2599C4.18351 16.6703 3 14.6499 3 11.9126V6.94173C3 5.75805 3.75743 4.70717 4.88037 4.33285L11.1304 2.24952ZM15.2803 10.0303C15.5732 9.73744 15.5732 9.26256 15.2803 8.96967C14.9874 8.67678 14.5126 8.67678 14.2197 8.96967L11 12.1893L9.78033 10.9697C9.48744 10.6768 9.01256 10.6768 8.71967 10.9697C8.42678 11.2626 8.42678 11.7374 8.71967 12.0303L10.4697 13.7803C10.6103 13.921 10.8011 14 11 14C11.1989 14 11.3897 13.921 11.5303 13.7803L15.2803 10.0303Z" fill="black" />
          </svg>
        </div>
        <div>
          <h5 class="card-title">حساب محمي</h5>
          <p class="card-text">كلمة مرورك محفوظة بشكل مشفّر.</p>
        </div>
      </div>
    </div>
    <!-- Cols -->
  </div>
</section>

<!-- Latest offers -->
<section class="container py-12">
  <h1 class="section-title">أحدث العروض</h1>
  <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
    <?php if (count($offers)) { ?>
      <!-- Components -->
      <?php foreach ($offers as $offer) { ?>
        <?php include __DIR__ . '/src/components/offer-card.php'; ?>
      <?php } ?>
      <!-- Components -->
    <?php } else { ?>
      <h4 class="empty-state col-span-full">لا توجد عروض الى الآن</h4>
    <?php } ?>
  </div>
</section>

<!-- Latest offers -->

<!-- Latest comments -->
<section class="container py-12">
  <h1 class="section-title">أحدث التعليقات</h1>
  <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
    <?php if (count($comments)) { ?>
      <!-- Elements -->
      <?php foreach ($comments as $comment) { ?>
        <?php include __DIR__ . '/src/components/comment-card.php'; ?>
      <?php } ?>
      <!-- Elements -->
    <?php } else { ?>
      <h4 class="empty-state col-span-full">لا توجد تعليقات الى الآن</h4>
    <?php } ?>
  </div>
</section>
<!-- Latest comments -->

<?php // Require other files

require_once __DIR__ . '/src/templates/footer.php';

?>