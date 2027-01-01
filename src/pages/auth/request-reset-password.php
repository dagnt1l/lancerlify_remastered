<?php

// Page title
$pageTitle = 'استعادة كلمة المرور';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';

// Fields cleaner
$fieldsCleaner = new FieldsCleaner();

// Send reset link
if (isset($_POST['send_reset_link'])) {
    // User fields
    $email = stringSanitizer($_POST['email']);

    // Get user informations from database
    $result = getQuery('SELECT id, email FROM users WHERE email = ? LIMIT 1;', 'assoc', true, $email);

    // If there's errors
    if (isset($errors)) {
        // Set user email in user fields session
        $userFields['email'] = $email;
    }

    // Check important fields is empty or not
    $fieldsCleaner->isEmpty($email);

    // If the email wasn't email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Push the value in array
        array_push($errors, 'الرجاء كتابة البريد الالكتروني بطريقة صحيحة');
    }

    // If there's not user with same email
    if (!isset($result)) {
        // Push the value in array
        array_push($errors, 'لا يوجد مستخدم بنفس البريد الالكتروني هذا');
    }

    // If there's not errors
    if (!count($errors)) {
        // Clear the inpts from user fields session
        unset($userFields);

        // Generate reset code
        $code = bin2hex(random_bytes(13));

        // Send password reset code to database
        postQuery('INSERT INTO passwords_reset (email, token, starts_at, expiry) VALUES (?, ?, ?, ?);', true, $email, $code, $currentDate, date('Y/m/d', strtotime('+1 day')));

        // Push the value in array
        array_push($successes, 'تم ارسال رابط الاستعادة بنجاح');
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- Request password reset -->
<section class="container">
    <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" class="login" method="POST">
        <div class="form-heading">
            <img src="<?= BASE_URL ?>public/images/logo.svg" alt="logo" class="mx-auto mb-4 size-10" />
            <h1 class="form-title">استعادة كلمة المرور</h1>
            <p class="form-text">اكتب بريدك المسجّل ونرسل لك رابطًا لتعيين كلمة مرور جديدة.</p>
        </div>
        <div class="form-content">
            <div class="grid gap-6">
                <div class="form-field">
                    <label for="email">البريد الالكتروني</label>
                    <input type="email" name="email" id="email" class="form-input" value="<?= isset($userInformations) ? $userInformations['email'] : '' ?>" required />
                </div>
            </div>
            <div class="*:hover:text-dimmed flex items-center justify-start *:text-sm">
                <a href="<?= BASE_URL ?>login.php">رجوع الى تسجيل الدخول</a>
            </div>
            <button name="send_reset_link" class="theme-primary butified">أرسل الرابط</button>
        </div>
    </form>
</section>
<!-- Request password reset -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>