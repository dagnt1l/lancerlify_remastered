<?php

// Page title
$pageTitle = 'تسجيل الدخول';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';

// If the user is signed in
if (isset($userInformations)) {
    // Redirect the user to not found page
    header('header: index.php');
    // Kill next process
    die();
}

// Fields cleaner
$fieldsCleaner = new FieldsCleaner();

// Login
if (isset($_POST['login'])) {
    // User fields
    $usernameOrEmail = stringSanitizer($_POST['username_or_email']);
    $password = stringSanitizer($_POST['password']);

    // Check if important field empty or not
    $fieldsCleaner->isEmpty($usernameOrEmail, $password);

    // Get user's informations
    $result = getQuery('SELECT id, full_name, username, email, password, bio, avatar, role FROM users WHERE username = ? OR email = ? LIMIT 1;', 'assoc', true, $usernameOrEmail, $usernameOrEmail);

    // If there's errors
    if (isset($errors)) {
        // Set the informations in user fields session
        $userFields['username_or_email'] = $usernameOrEmail;
        $userFields['password'] = $password;
    }

    // If there's not user with this informations
    if (!isset($result)) {
        // Push the value in array
        array_push($errors, 'الحساب غير موجود');
    } else {
        // If the password doesn't correct
        if (!password_verify($password, $result['password'])) {
            // Push the value in array
            array_push($errors, 'معلوماتك خاطئة');
        }
    }

    // If there's not errors
    if (!count($errors)) {
        // Clear the inpts from user fields session
        unset($userFields);

        // Set user's infromations inside user informations session
        $_SESSION['user_informations']['id'] = $result['id'];
        $_SESSION['user_informations']['full_name'] = $result['full_name'];
        $_SESSION['user_informations']['username'] = $result['username'];
        $_SESSION['user_informations']['email'] = $result['email'];
        $_SESSION['user_informations']['bio'] = $result['bio'];
        $_SESSION['user_informations']['avatar'] = $result['avatar'];
        $_SESSION['user_informations']['role'] = $result['role'];

        // Redirect the user to main page
        header('location: index.php');
        // Kill next proccess
        die();
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>


<!-- Login -->
 <section class="container">
    <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" class="login" method="POST">
        <div class="form-heading">
            <img src="<?= BASE_URL ?>public/images/logo.svg" alt="logo" class="mx-auto mb-4 size-10" />
            <h1 class="form-title">اهلًا بعودتك</h1>
            <p class="form-text">ادخل بياناتك للوصول الى حسابك</p>
        </div>
        <div class="form-content">
            <div class="grid gap-6">
                <div class="form-field">
                    <label for="username-or-email">اسم المستخدم او البريد الالكتروني</label>
                    <input type="text" name="username_or_email" id="username-or-email" class="form-input" required />
                </div>
                <div class="form-field">
                    <label for="password">كلمة المرور</label>
                    <input type="password" name="password" id="password" class="form-input" required min="8" />
                    <button class="password-toggler" data-target="#password"></button>
                </div>
            </div>
            <div class="*:hover:text-dimmed flex items-center justify-between *:text-sm">
                <a href="<?= BASE_URL ?>request-reset-password.php">نسيت كلمة المرور؟</a>
                <a href="<?= BASE_URL ?>register.php">إنشاء حساب</a>
            </div>
            <button name="login" class="theme-primary butified">تسجيل الدخول</button>
        </div>
    </form>
</section>
<!-- Login -->

<!-- Current page scripts -->
 <script src="<?= BASE_URL ?>src/js/password-toggler.js"></script>
<!-- Current page scripts -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>
